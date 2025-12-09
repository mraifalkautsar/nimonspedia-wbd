import React, { useState, useEffect } from 'react';

const ReviewModeration = () => {
    const [reviews, setReviews] = useState([]);
    const [loading, setLoading] = useState(true);
    const [page, setPage] = useState(1);
    const [totalPages, setTotalPages] = useState(1);
    const [replyMode, setReplyMode] = useState(null);
    const [replyText, setReplyText] = useState("");
    const [filterStatus, setFilterStatus] = useState("all"); 

    const adminToken = localStorage.getItem('admin_token');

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
        } catch (error) {
            console.error(error);
        }
        setLoading(false);
    };

    useEffect(() => {
        fetchReviews();
    }, [page, filterStatus]);

    const toggleHideReview = async (reviewId, currentStatus) => {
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

    const getAdminIdFromToken = () => {
        const token = localStorage.getItem('admin_token');
        if (!token) return null;

        try {
            const base64Url = token.split('.')[1];
            const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
            const jsonPayload = decodeURIComponent(window.atob(base64).split('').map(function(c) {
                return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
            }).join(''));

            const decoded = JSON.parse(jsonPayload);
            // BELUM FIX pilih payload jwt
            return decoded.user_id || decoded.id || decoded.sub; 
        } catch (e) {
            console.error("Gagal decode token:", e);
            return null;
        }
    };

    const submitReply = async (reviewId) => {
        if (!replyText.trim()) return;

        const adminId = getAdminIdFromToken();

        if (!adminId) {
            alert("Sesi Admin tidak valid. Silakan login ulang.");
            return; 
        }

        try {
            const response = await fetch('/api/admin/review/reply', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${adminToken}`
                },
                body: JSON.stringify({ 
                    review_id: reviewId,
                    reply_text: replyText,
                    admin_id: adminId
                })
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
        <div className="min-h-screen bg-gray-50 p-6 font-sans text-gray-800">
            {/* --- HEADER --- */}
            <header className="flex justify-between items-center mb-6">
                <h1 className="text-2xl font-bold text-gray-900">Moderasi Ulasan Produk</h1>
                {/* Placeholder Logout/User Info */}
                <div className="text-sm text-gray-500">Admin Dashboard</div>
            </header>

            {/* --- FILTER BAR (Mirip Products.php) --- */}
            <div className="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-6 flex flex-col md:flex-row gap-4 items-end">
                <div className="flex-grow w-full">
                    <label className="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-2">
                        Status Ulasan
                    </label>
                    <select 
                        value={filterStatus}
                        onChange={(e) => setFilterStatus(e.target.value)}
                        className="w-full p-3 bg-gray-50 border-2 border-gray-200 rounded-lg font-medium text-gray-700 focus:outline-none focus:border-yellow-500 transition-colors"
                    >
                        <option value="all">Semua Status</option>
                        <option value="visible">Visible (Tampil)</option>
                        <option value="hidden">Hidden (Disembunyikan)</option>
                    </select>
                </div>
                
                <button 
                    onClick={fetchReviews}
                    className="w-full md:w-auto px-8 py-3 bg-yellow-500 text-white font-semibold rounded-lg shadow hover:bg-yellow-600 hover:-translate-y-0.5 transition-all uppercase tracking-wide text-sm"
                >
                    Refresh Data
                </button>
            </div>

            {/* --- CONTENT AREA --- */}
            <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                {loading ? (
                    <div className="p-8 text-center">
                        <div className="inline-block w-8 h-8 border-4 border-gray-200 border-t-yellow-500 rounded-full animate-spin mb-2"></div>
                        <p className="text-gray-500">Memuat ulasan...</p>
                    </div>
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full text-left">
                            <thead className="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th className="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th className="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Produk</th>
                                    <th className="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Reviewer</th>
                                    <th className="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Rating & Komentar</th>
                                    <th className="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Status</th>
                                    <th className="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-100">
                                {reviews.length === 0 ? (
                                    <tr>
                                        <td colSpan="6" className="p-8 text-center text-gray-500">
                                            Tidak ada data ulasan.
                                        </td>
                                    </tr>
                                ) : (
                                    reviews.map((review) => (
                                        <tr key={review.review_id} className={`hover:bg-gray-50 transition-colors ${review.is_hidden ? 'bg-red-50/50' : ''}`}>
                                            <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                                <div className="font-medium text-gray-900">{new Date(review.created_at).toLocaleDateString('id-ID')}</div>
                                                <div className="text-xs">{new Date(review.created_at).toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'})}</div>
                                            </td>
                                            <td className="px-6 py-4 text-sm text-gray-900 font-medium max-w-xs truncate">
                                                {review.product_name}
                                            </td>
                                            <td className="px-6 py-4 text-sm">
                                                <div className="font-medium text-gray-900">{review.buyer_name}</div>
                                                <div className="text-xs text-gray-500">{review.buyer_email}</div>
                                            </td>
                                            <td className="px-6 py-4 text-sm min-w-[300px]">
                                                {/* Rating & Komentar Buyer */}
                                                <div className="flex text-yellow-400 mb-1 text-base">
                                                    {"★".repeat(review.rating)}
                                                    <span className="text-gray-300">{"★".repeat(5 - review.rating)}</span>
                                                </div>
                                                <p className="text-gray-700 italic bg-gray-50 p-3 rounded-lg border border-gray-100 mb-3">
                                                    "{review.comment}"
                                                </p>

                                                {review.seller_reply && (
                                                    <div className="mb-3 p-3 bg-blue-50 border-l-4 border-blue-400 rounded-r-lg shadow-sm">
                                                        <p className="text-xs font-bold text-blue-700 mb-1">Respon Penjual:</p>
                                                        <p className="text-sm text-gray-700">{review.seller_reply}</p>
                                                    </div>
                                                )}

                                                {review.admin_reply ? (
                                                    <div className="mt-2 p-3 bg-green-50 border-l-4 border-green-500 rounded-r-lg shadow-sm">
                                                        <p className="text-xs font-bold text-green-700 mb-1">Balasan Admin:</p>
                                                        <p className="text-sm text-gray-700">{review.admin_reply}</p>
                                                    </div>
                                                ) : (
                                                    <>
                                                        {replyMode === review.review_id ? (
                                                            <div className="mt-3 p-3 bg-white border border-blue-200 rounded-lg shadow-md animate-fade-in">
                                                                <label className="block text-xs font-semibold text-blue-600 mb-1">Balasan Admin:</label>
                                                                <textarea 
                                                                    className="w-full p-2 text-sm border border-gray-300 rounded focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" 
                                                                    rows="2"
                                                                    placeholder="Tulis balasan..."
                                                                    value={replyText}
                                                                    onChange={(e) => setReplyText(e.target.value)}
                                                                />
                                                                <div className="flex justify-end gap-2 mt-2">
                                                                    <button 
                                                                        onClick={() => { setReplyMode(null); setReplyText(""); }}
                                                                        className="px-3 py-1 text-xs font-medium text-gray-600 hover:bg-gray-100 rounded"
                                                                    >
                                                                        Batal
                                                                    </button>
                                                                    <button 
                                                                        onClick={() => submitReply(review.review_id)}
                                                                        className="px-3 py-1 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded shadow-sm"
                                                                    >
                                                                        Kirim
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        ) : (
                                                            <button 
                                                                onClick={() => { setReplyMode(review.review_id); setReplyText(""); }}
                                                                className="mt-2 text-xs font-medium text-blue-600 hover:text-blue-800 hover:underline flex items-center gap-1"
                                                            >
                                                                <svg className="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                                                Balas Ulasan
                                                            </button>
                                                        )}
                                                    </>
                                                )}
                                            </td>
                                            <td className="px-6 py-4 text-center">
                                                {review.is_hidden ? (
                                                    <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 uppercase tracking-wide">
                                                        Hidden
                                                    </span>
                                                ) : (
                                                    <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 uppercase tracking-wide">
                                                        Visible
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-6 py-4 text-center">
                                                <button 
                                                    onClick={() => toggleHideReview(review.review_id, review.is_hidden)}
                                                    className={`px-4 py-2 text-xs font-bold uppercase rounded shadow-sm transition-all transform active:scale-95 ${
                                                        review.is_hidden 
                                                        ? 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' 
                                                        : 'bg-red-500 text-white hover:bg-red-600 hover:shadow-md'
                                                    }`}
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
                
                <div className="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                    <span className="text-sm text-gray-600">
                        Halaman <span className="font-medium text-gray-900">{page}</span> dari <span className="font-medium text-gray-900">{totalPages}</span>
                    </span>
                    <div className="flex gap-2">
                        <button 
                            onClick={() => setPage(p => Math.max(1, p - 1))}
                            disabled={page === 1}
                            className="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm"
                        >
                            Previous
                        </button>
                        <button 
                            onClick={() => setPage(p => Math.min(totalPages, p + 1))}
                            disabled={page === totalPages}
                            className="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm"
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