/**
 * XHttp - tiny XMLHttpRequest wrapper (Promise-based)
 * - Supports JSON and FormData
 * - Supports timeout, abort (via AbortController.signal), progress callbacks
 * - Auto-attaches CSRF token from meta[name="csrf-token"] or cookie named "csrf"
 */
class XHttp {
  constructor(opts = {}) {
    this.defaultTimeout = opts.timeout ?? 15000; // ms
    this.defaultHeaders = Object.assign({}, opts.headers || {});
    this.defaultHeaders['X-Requested-With'] = this.defaultHeaders['X-Requested-With'] || 'XMLHttpRequest';
    this.csrfHeader = opts.csrfHeader || 'X-CSRF-Token';
    this.csrfMetaName = opts.csrfMetaName || 'csrf-token';
  }

  // Helper: read CSRF token from meta tag or cookie
  _readCsrfToken() {
    const meta = document.querySelector(`meta[name="${this.csrfMetaName}"]`);
    if (meta && meta.content) return meta.content;
    // fallback to cookie named csrf
    const match = document.cookie.match(/(?:^|; )csrf=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : null;
  }

  // Helper: parse response headers string into object
  _parseHeaders(headerStr) {
    const headers = {};
    if (!headerStr) return headers;
    const lines = headerStr.trim().split(/[\r\n]+/);
    lines.forEach(line => {
      const parts = line.split(': ');
      const key = parts.shift();
      const val = parts.join(': ');
      headers[key.toLowerCase()] = val;
    });
    return headers;
  }

  // generic request
  request(method, url, { headers = {}, data = null, timeout = null, responseType = 'json', withCredentials = false, onProgress = null, onUploadProgress = null, signal = null } = {}) {
    return new Promise((resolve, reject) => {
      const xhr = new XMLHttpRequest();

      xhr.open(method.toUpperCase(), url, true);
      xhr.withCredentials = !!withCredentials;
      xhr.timeout = typeof timeout === 'number' ? timeout : this.defaultTimeout;

      // attach combined headers
      const finalHeaders = Object.assign({}, this.defaultHeaders, headers);

      // attach CSRF header if available and not already set
      if (!finalHeaders[this.csrfHeader]) {
        const csrf = this._readCsrfToken();
        if (csrf) finalHeaders[this.csrfHeader] = csrf;
      }

      for (const k of Object.keys(finalHeaders)) {
        // don't set content-type if we will send FormData (browser sets boundary)
        if (data instanceof FormData && k.toLowerCase() === 'content-type') continue;
        xhr.setRequestHeader(k, finalHeaders[k]);
      }

      if (responseType !== 'json' && responseType !== 'text') {
        try { xhr.responseType = responseType; } catch (e) { /* ignore */ }
      }

      // progress callbacks
      if (typeof onProgress === 'function') {
        xhr.addEventListener('progress', (e) => {
          if (e.lengthComputable) onProgress({loaded: e.loaded, total: e.total, percent: Math.round((e.loaded / e.total) * 100)});
        });
      }
      if (typeof onUploadProgress === 'function' && xhr.upload) {
        xhr.upload.addEventListener('progress', (e) => {
          if (e.lengthComputable) onUploadProgress({loaded: e.loaded, total: e.total, percent: Math.round((e.loaded / e.total) * 100)});
        });
      }

      // attach abort via AbortController.signal
      let aborted = false;
      const onAbort = () => {
        aborted = true;
        try { xhr.abort(); } catch (e) {}
        reject(new DOMException('Aborted', 'AbortError'));
      };
      if (signal) {
        if (signal.aborted) return onAbort();
        signal.addEventListener('abort', onAbort, { once: true });
      }

      xhr.onload = () => {
        if (signal) signal.removeEventListener('abort', onAbort);
        const status = xhr.status === 1223 ? 204 : xhr.status;
        const headerStr = xhr.getAllResponseHeaders();
        const responseHeaders = this._parseHeaders(headerStr);
        const finalUrl = xhr.responseURL || null;

        let parsed = null;
        const contentType = (responseHeaders['content-type'] || '').toLowerCase();
        const maybeJson = contentType.includes('application/json') || responseType === 'json';
        try {
          if (maybeJson) {
            parsed = xhr.responseText ? JSON.parse(xhr.responseText) : null;
          } else if (responseType === 'text' || responseType === 'json') {
            parsed = xhr.responseText;
          } else {
            parsed = xhr.response;
          }
        } catch (err) {
          return reject({ type: 'parse_error', message: 'Invalid JSON response', status, xhr, responseHeaders });
        }

        // treat 2xx and 3xx as success (3xx usually followed), others as error
        if (status >= 200 && status < 400) {
          resolve({ status, data: parsed, headers: responseHeaders, xhr, responseURL: finalUrl });
        } else {
          const errMsg = (parsed && (parsed.error || parsed.message)) ? (parsed.error || parsed.message) : `HTTP ${status}`;
          reject({ type: 'http_error', status, message: errMsg, data: parsed, headers: responseHeaders, xhr });
        }
      };

      xhr.onerror = () => {
        if (signal) signal.removeEventListener('abort', onAbort);
        reject({ type: 'network_error', message: 'Network error or CORS issue', xhr });
      };

      xhr.ontimeout = () => {
        if (signal) signal.removeEventListener('abort', onAbort);
        reject({ type: 'timeout', message: 'Request timed out', xhr });
      };

      // send data
      try {
        if (!data) {
          xhr.send();
        } else if (data instanceof FormData) {
          xhr.send(data);
        } else if (typeof data === 'string' || data instanceof ArrayBuffer || data instanceof Blob) {
          xhr.send(data);
        } else {
          xhr.setRequestHeader('Content-Type', 'application/json;charset=UTF-8');
          xhr.send(JSON.stringify(data));
        }
      } catch (err) {
        if (signal) signal.removeEventListener('abort', onAbort);
        reject({ type: 'send_error', message: err.message || 'Send error', error: err });
      }
    });
  }

  /* Helpers */
  get(url, opts = {}) {
    return this.request('GET', url, opts);
  }
  post(url, body = null, opts = {}) {
    return this.request('POST', url, Object.assign({}, opts, { data: body }));
  }
  put(url, body = null, opts = {}) {
    return this.request('PUT', url, Object.assign({}, opts, { data: body }));
  }
  delete(url, body = null, opts = {}) {
    return this.request('DELETE', url, Object.assign({}, opts, { data: body }));
  }

  // helper: submit a form element as FormData
  postForm(url, formElement, opts = {}) {
    const fd = new FormData(formElement);
    return this.post(url, fd, Object.assign({}, opts, { headers: opts.headers || {} }));
  }

  // helper: post JSON from object
  postJSON(url, obj, opts = {}) {
    const headers = Object.assign({}, opts.headers || {}, { 'Accept': 'application/json' });
    return this.post(url, obj, Object.assign({}, opts, { headers }));
  }
}
