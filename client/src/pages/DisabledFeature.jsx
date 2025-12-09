import React from 'react';
import { useNavigate } from 'react-router-dom';
import '../styles/disabled.css';

/**
 * DisabledFeature page
 * Props:
 * - featureName: string (optional) - name of the feature
 * - reason: string (optional) - reason why disabled
 * - level: 'global' | 'user' (optional) - whether it's global maintenance or user-specific restriction
 */
export default function DisabledFeature({ featureName, reason, level = 'global' }) {
  const navigate = useNavigate();

  const title = featureName ? `${featureName} tidak tersedia` : 'Halaman tidak tersedia';

  const message = (() => {
    if (level === 'global') return reason || 'Maintenance';
    return reason || 'Fitur ini tidak tersedia untuk akun Anda.';
  })();

  return (
    <div className="disabled-page">
      <div className="disabled-card">
        <div className="disabled-icon" aria-hidden>
          ⚠️
        </div>
        <h1 className="disabled-title">{title}</h1>
        <p className="disabled-message">
          {level === 'global' ? (
            <>
              Kami sedang melakukan pemeliharaan pada fitur ini.
              <br />
              <strong>{message}</strong>
            </>
          ) : (
            <>
              <strong>Alasan:</strong> {message}
            </>
          )}
        </p>

        <div className="disabled-actions">
          <button className="btn btn-secondary" onClick={() => navigate(-1)}>
            Kembali
          </button>
          <button className="btn btn-primary" onClick={() => navigate('/') }>
            Beranda
          </button>
        </div>
      </div>
    </div>
  );
}
