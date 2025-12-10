import React, { useState, useEffect } from 'react';
import '../styles/reviewModeration.css';

const ReviewModeration = () => {
  /* same state + functions as before (fetchReviews, toggleHideReview, submitReply) */
  const [reviews, setReviews] = useState([]);
  const [loading, setLoading] = useState(true);
  const [page, setPage] = useState(1);
  const [totalPages, setTotalPages] = useState(1);
  const [replyMode, setReplyMode] = useState(null);
  const [replyText, setReplyText] = useState("");
  const [filterStatus, setFilterStatus] = useState("all");
  const adminToken = localStorage.getItem('adminAccessToken');

  const fetchReviews = async () => {
    setLoading(true);
    try {
      const response = await fetch(`/api/admin/reviews?page=${page}&status=${filterStatus}`, {
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${adminToken}`
        }
      });
      const result = await response.json();
      if (result.success) {
        setReviews(result.data);
        if (result.pagination) setTotalPages(result.pagination.pages);
      }
    } catch (err) {
      console.error(err);
    }
    setLoading(false);
  };

  useEffect(() => { fetchReviews(); }, [page, filterStatus]);

  const toggleHideReview = async (reviewId) => {
    if (!confirm(`Yakin ingin mengubah status ulasan ini?`)) return;
    try {
      const response = await fetch('/api/admin/review/toggle-hide', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${adminToken}`
        },
        body: JSON.stringify({ review_id: reviewId })
      });
      const result = await response.json();
      if (result.success) {
        setReviews(reviews.map(r => r.review_id === reviewId ? { ...r, is_hidden: !r.is_hidden } : r));
      } else {
        alert(result.message);
      }
    } catch (error) { console.error(error); }
  };

  const submitReply = async (reviewId) => {
    if (!replyText.trim()) return;
    if (!adminToken) { alert("Sesi Admin tidak valid. Silakan login ulang."); return; }
    try {
      const response = await fetch('/api/admin/review/reply', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${adminToken}`
        },
        body: JSON.stringify({ review_id: reviewId, reply_text: replyText })
      });
      const result = await response.json();
      if (result.success) {
        alert("Balasan terkirim!");
        setReplyMode(null);
        setReplyText("");
        fetchReviews();
      } else {
        alert(result.message);
      }
    } catch (error) { console.error(error); }
  };

  return (
    <div className="rm-root rm-container">
      {/* HEADER */}
      <header className="rm-header">
        <h1 className="rm-title">Moderasi Ulasan Produk</h1>
        <div className="rm-subtle">Admin Dashboard</div>
      </header>

      {/* FILTER BAR */}
      <div className="rm-filter">
        <div className="rm-field">
          <label className="rm-label">Status Ulasan</label>
          <select
            value={filterStatus}
            onChange={(e) => setFilterStatus(e.target.value)}
            className="rm-select"
          >
            <option value="all">Semua Status</option>
            <option value="visible">Visible (Tampil)</option>
            <option value="hidden">Hidden (Disembunyikan)</option>
          </select>
        </div>

        <button onClick={fetchReviews} className="rm-btn rm-btn--primary">
          Refresh Data
        </button>
      </div>

      {/* CONTENT */}
      <div className="rm-card">
        {loading ? (
          <div className="rm-loading">
            <div className="rm-spinner" />
            <p className="rm-text-xs">Memuat ulasan...</p>
          </div>
        ) : (
          <div style={{ overflowX: 'auto' }}>
            <table className="rm-table">
              <thead className="rm-thead">
                <tr>
                  <th className="rm-th">Tanggal</th>
                  <th className="rm-th">Produk</th>
                  <th className="rm-th">Reviewer</th>
                  <th className="rm-th">Rating & Komentar</th>
                  <th className="rm-th" style={{ textAlign: 'center' }}>Status</th>
                  <th className="rm-th" style={{ textAlign: 'center' }}>Aksi</th>
                </tr>
              </thead>

              <tbody className="rm-tbody">
                {reviews.length === 0 ? (
                  <tr>
                    <td colSpan="6" className="rm-td" style={{ textAlign: 'center' }}>
                      Tidak ada data ulasan.
                    </td>
                  </tr>
                ) : (
                  reviews.map((review) => (
                    <tr key={review.review_id} className={review.is_hidden ? 'rm-row--hidden' : ''}>
                      <td className="rm-td">
                        <div style={{ fontWeight: 700 }}>{new Date(review.created_at).toLocaleDateString('id-ID')}</div>
                        <div className="rm-text-xs">{new Date(review.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}</div>
                      </td>

                      <td className="rm-td rm-font-medium rm-truncate">{review.product_name}</td>

                      <td className="rm-td">
                        <div style={{ fontWeight: 700 }}>{review.buyer_name}</div>
                        <div className="rm-text-xs">{review.buyer_email}</div>
                      </td>

                      <td className="rm-td" style={{ minWidth: 300 }}>
                        <div className="rm-stars" aria-hidden>
                          {Array.from({length: review.rating}).map((_, i) => <span key={i}>★</span>)}
                          {Array.from({length: 5 - review.rating}).map((_, i) => <span key={'e'+i} className="rm-star--empty">★</span>)}
                        </div>

                        <p className="rm-comment">"{review.comment}"</p>

                        {review.seller_reply && (
                          <div className="rm-seller-reply">
                            <p className="rm-text-xs" style={{ fontWeight: 700, color: '#1e3a8a', marginBottom: 6 }}>Respon Penjual:</p>
                            <p style={{ fontSize: 14, color: '#374151' }}>{review.seller_reply}</p>
                          </div>
                        )}

                        {review.admin_reply ? (
                          <div className="rm-admin-reply">
                            <p className="rm-text-xs" style={{ fontWeight: 700, color: '#047857', marginBottom: 6 }}>Balasan Admin:</p>
                            <p style={{ fontSize: 14, color: '#374151' }}>{review.admin_reply}</p>
                          </div>
                        ) : (
                          <>
                            {replyMode === review.review_id ? (
                              <div className="rm-reply-form">
                                <label className="rm-label" style={{ marginBottom: 6, textTransform: 'none' }}>Balasan Admin:</label>
                                <textarea
                                  className="rm-textarea"
                                  rows="2"
                                  placeholder="Tulis balasan..."
                                  value={replyText}
                                  onChange={(e) => setReplyText(e.target.value)}
                                />
                                <div style={{ display: 'flex', justifyContent: 'flex-end', gap: 8, marginTop: 10 }}>
                                  <button onClick={() => { setReplyMode(null); setReplyText(''); }} className="rm-small-btn rm-small-btn--neutral">Batal</button>
                                  <button onClick={() => submitReply(review.review_id)} className="rm-small-btn rm-small-btn--danger">Kirim</button>
                                </div>
                              </div>
                            ) : (
                              <button onClick={() => { setReplyMode(review.review_id); setReplyText(''); }} className="rm-link">
                                <svg style={{ width: 14, height: 14 }} fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                Balas Ulasan
                              </button>
                            )}
                          </>
                        )}
                      </td>

                      <td className="rm-td" style={{ textAlign: 'center' }}>
                        {review.is_hidden ? (
                          <span className="rm-badge rm-badge--hidden">Hidden</span>
                        ) : (
                          <span className="rm-badge rm-badge--visible">Visible</span>
                        )}
                      </td>

                      <td className="rm-td" style={{ textAlign: 'center' }}>
                        <button
                          onClick={() => toggleHideReview(review.review_id)}
                          className={`rm-small-btn ${review.is_hidden ? 'rm-small-btn--neutral' : 'rm-small-btn--danger'}`}
                        >
                          {review.is_hidden ? "Unhide" : "Hide"}
                        </button>
                      </td>
                    </tr>
                  ))
                )}
              </tbody>
            </table>
          </div>
        )}

        <div className="rm-footer">
          <span className="rm-text-xs">Halaman <strong style={{ color: '#111827' }}>{page}</strong> dari <strong style={{ color: '#111827' }}>{totalPages}</strong></span>

          <div className="rm-pager">
            <button
              onClick={() => setPage(p => Math.max(1, p - 1))}
              disabled={page === 1}
              className={`rm-small-btn rm-small-btn--neutral ${page === 1 ? 'rm-disabled' : ''}`}
            >
              Previous
            </button>
            <button
              onClick={() => setPage(p => Math.min(totalPages, p + 1))}
              disabled={page === totalPages}
              className={`rm-small-btn rm-small-btn--neutral ${page === totalPages ? 'rm-disabled' : ''}`}
            >
              Next
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};

export default ReviewModeration;
