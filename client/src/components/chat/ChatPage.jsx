import { useEffect, useMemo, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { ChatDetailLayout } from './ChatDetailLayout';
import { Navbar } from '../Navbar';
import { Footer } from '../Footer';
import { useAuthUser } from '../../hooks/useAuthUser';
import {
    fetchChatRooms,
    markMessagesAsRead,
    ensureRoom,
    fetchStoresForChat,
    uploadChatImage,
    fetchInvoicesForRoom,
    fetchOrderDetail,
} from '../../api/chat';
import { useChatSocket } from '../../hooks/useChatSocket';
import { ProductAttachModal } from './ProductAttachModal';
import { ProductMessageCard } from './ProductMessageCard';
import { InvoiceAttachModal } from './InvoiceAttachModal';
import { InvoiceDetailModal } from './InvoiceDetailModal';

function formatRoomDateLabel(dateString) {
    if (!dateString) return '';

    const date = new Date(dateString);
    const now = new Date();

    const diffMs = now - date;
    const diffMin = Math.floor(diffMs / 60000);

    if (diffMin < 60) {
        if (diffMin <= 1) {
            return 'Baru saja';
        }
        return `${diffMin} menit yang lalu`;
    }

    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    const messageDay = new Date(date.getFullYear(), date.getMonth(), date.getDate());
    const diffDay = Math.floor((today - messageDay) / (1000 * 60 * 60 * 24));

    if (diffDay === 1) {
        return 'Kemarin';
    }

    const isDifferentYear = date.getFullYear() !== now.getFullYear();

    if (isDifferentYear) {
        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
        });
    }

    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
    });
}

export function ChatPage() {
    const { user, loading: authLoading } = useAuthUser();
    const [searchParams] = useSearchParams();

    const storeIdFromUrl = searchParams.get('store_id');
    const roleParam = searchParams.get('role');

    const roleUpper = (roleParam || user?.role || '').toUpperCase();
    const isBuyer = roleUpper === 'BUYER';

    const [rooms, setRooms] = useState([]);
    const [roomsLoading, setRoomsLoading] = useState(true);
    const [roomsError, setRoomsError] = useState(null);

    const [activeRoomKey, setActiveRoomKey] = useState(null);

    // utk dropdown "+ Chat Room"
    const [storeOptions, setStoreOptions] = useState([]);
    const [storesLoading, setStoresLoading] = useState(false);

    const [productModalOpen, setProductModalOpen] = useState(false);
    const [products, setProducts] = useState([]);
    const [productsLoading, setProductsLoading] = useState(false);
    const [productSearch, setProductSearch] = useState('');

    const [invoiceModalOpen, setInvoiceModalOpen] = useState(false);
    const [invoices, setInvoices] = useState([]);
    const [invoicesLoading, setInvoicesLoading] = useState(false);
    const [invoicesError, setInvoicesError] = useState(null);

    const [invoiceDetailOpen, setInvoiceDetailOpen] = useState(false);
    const [invoiceDetailLoading, setInvoiceDetailLoading] = useState(false);
    const [invoiceDetail, setInvoiceDetail] = useState(null);

    const activeRoom = useMemo(
        () =>
            rooms.find(
                (r) =>
                    activeRoomKey &&
                    Number(r.store_id) === Number(activeRoomKey.store_id) &&
                    Number(r.buyer_id) === Number(activeRoomKey.buyer_id)
            ) || null,
        [rooms, activeRoomKey]
    );

    // 1. Load daftar toko untuk buyer
    useEffect(() => {
        if (!user || !isBuyer) return;

        setStoresLoading(true);
        fetchStoresForChat({ user })
            .then((data) => {
                setStoreOptions(data || []);
            })
            .catch((err) => {
                console.error('Failed to load store options', err);
            })
            .finally(() => setStoresLoading(false));
    }, [user, isBuyer]);

    // 2. Load daftar rooms
    useEffect(() => {
        if (!user) return;

        setRoomsLoading(true);
        setRoomsError(null);

        fetchChatRooms({ role: roleUpper, user })
            .then(async (data) => {
                let roomsData = data || [];
                if (storeIdFromUrl && isBuyer) {
                    const storeIdNum = Number(storeIdFromUrl);
                    const buyerId = user.user_id ?? user.id;

                    if (!Number.isNaN(storeIdNum) && buyerId) {
                        const existing = roomsData.find(
                            (r) => Number(r.store_id) === storeIdNum
                        );

                        if (!existing) {
                            try {
                                await ensureRoom({
                                    storeId: storeIdNum,
                                    buyerId,
                                    user,
                                });
                                roomsData = await fetchChatRooms({ role: roleUpper, user });
                            } catch (err) {
                                console.error('ensureRoom failed:', err);
                            }
                        }
                    }
                }

                roomsData = roomsData.map((room) => ({
                    ...room,
                    dateLabel: formatRoomDateLabel(room.lastMessageAt),
                }));

                roomsData.sort((a, b) => {
                    const aTime = a.lastMessageAt ? new Date(a.lastMessageAt).getTime() : 0;
                    const bTime = b.lastMessageAt ? new Date(b.lastMessageAt).getTime() : 0;
                    return bTime - aTime;
                });

                setRooms(roomsData);

                if (roomsData.length > 0) {
                    if (storeIdFromUrl) {
                        const storeIdNum = Number(storeIdFromUrl);
                        const target = roomsData.find(
                            (r) => Number(r.store_id) === storeIdNum
                        );
                        if (target) {
                            setActiveRoomKey({
                                store_id: target.store_id,
                                buyer_id: target.buyer_id,
                            });
                            return;
                        }
                    }
                    setActiveRoomKey((prev) => prev ?? {
                        store_id: roomsData[0].store_id,
                        buyer_id: roomsData[0].buyer_id,
                    });
                } else {
                    setActiveRoomKey(null);
                }
            })
            .catch((err) => {
                console.error('Failed to load rooms', err);
                setRoomsError(err.message || 'Failed to load chat rooms');
            })
            .finally(() => setRoomsLoading(false));
    }, [user, roleUpper, storeIdFromUrl, isBuyer]);

    // 3. Socket: messages & send
    const {
        socket,
        connected,
        sendMessage: sendSocketMessage,
        messages,
        typingUser,
        messagesLoading,
    } = useChatSocket(
        activeRoom
            ? {
                store_id: activeRoom.store_id,
                buyer_id: activeRoom.buyer_id,
            }
            : null,
        user
    );

    useEffect(() => {
        if (!socket) return;

        function handleSidebarRealtime(payload) {
            const { store_id, buyer_id, content, created_at } = payload || {};

            setRooms((prev) => {
                const updated = [...prev];
                const index = updated.findIndex(
                    (r) =>
                        Number(r.store_id) === Number(store_id) &&
                        Number(r.buyer_id) === Number(buyer_id)
                );
                if (index === -1) return prev;

                const room = { ...updated[index] };
                room.lastMessage = content;
                room.lastMessageAt = created_at;
                room.dateLabel = formatRoomDateLabel(created_at);

                const isCurrentRoom =
                    activeRoom &&
                    Number(activeRoom.store_id) === Number(store_id) &&
                    Number(activeRoom.buyer_id) === Number(buyer_id);

                if (!isCurrentRoom) {
                    room.unreadCount = (room.unreadCount || 0) + 1;
                } else {
                    room.unreadCount = 0;
                }

                updated.splice(index, 1);
                updated.unshift(room);

                updated.sort((a, b) => {
                    const aTime = a.lastMessageAt ? new Date(a.lastMessageAt).getTime() : 0;
                    const bTime = b.lastMessageAt ? new Date(b.lastMessageAt).getTime() : 0;
                    return bTime - aTime; // DESC order
                });

                return updated;
            });
        }

        socket.on('message_new', handleSidebarRealtime);
        return () => {
            socket.off('message_new', handleSidebarRealtime);
        };
    }, [socket, activeRoom]);

    // 4. Mark messages as read
    useEffect(() => {
        if (!user || !activeRoom) return;

        const { store_id, buyer_id } = activeRoom;
        if (!store_id || !buyer_id) return;

        markMessagesAsRead({
            storeId: store_id,
            buyerId: buyer_id,
            user,
        }).catch((err) => {
            console.warn('Failed to mark as read:', err);
        });
    }, [user, activeRoom]);

    const handleSelectRoom = (room) => {
        setActiveRoomKey({
            store_id: room.store_id,
            buyer_id: room.buyer_id,
        });

        setRooms((prev) =>
            prev.map((r) =>
                Number(r.store_id) === Number(room.store_id) &&
                    Number(r.buyer_id) === Number(room.buyer_id)
                    ? { ...r, unreadCount: 0 }
                    : r
            )
        );
    };

    useEffect(() => {
        if (!productModalOpen || !activeRoom?.store_id) return;

        const controller = new AbortController();

        const fetchProducts = async () => {
            try {
                setProductsLoading(true);

                const qs = new URLSearchParams({
                    store_id: activeRoom.store_id,
                    q: productSearch,
                });

                const res = await fetch(`/node/api/products?${qs.toString()}`, {
                    signal: controller.signal,
                });

                const json = await res.json();
                setProducts(json.data || []);
            } catch (e) {
                if (e.name !== 'AbortError') {
                    console.error('fetch products error', e);
                    setProducts([]);
                }
            } finally {
                setProductsLoading(false);
            }
        };

        fetchProducts();
        return () => controller.abort();
    }, [productModalOpen, activeRoom?.store_id, productSearch]);

    useEffect(() => {
        if (!invoiceModalOpen) return;
        if (!activeRoom || !user) return;

        setInvoicesLoading(true);
        setInvoicesError(null);
        fetchInvoicesForRoom({
            storeId: activeRoom.store_id,
            buyerId: activeRoom.buyer_id,
            user,
        })
            .then((data) => {
                setInvoices(data || []);
                setInvoicesError(null);
            })
            .catch((err) => {
                console.error('Failed to fetch invoices:', err);
                setInvoices([]);
                setInvoicesError(err.message || 'Gagal memuat transaksi');
            })
            .finally(() => setInvoicesLoading(false));
    }, [invoiceModalOpen, activeRoom, user]);

    const handleSendMessage = async (text) => {
        if (!text.trim() || !activeRoom || !user) return;
        if (!connected) {
            alert('Koneksi chat sedang terputus, coba beberapa saat lagi.');
            return;
        }

        const trimmed = text.trim();
        sendSocketMessage(trimmed);
    };

    const handleSendImage = async (file) => {
        if (!file || !activeRoom || !user) return;
        if (!connected) {
            alert('Koneksi chat sedang terputus, coba beberapa saat lagi.');
            return;
        }

        try {
            const { store_id, buyer_id } = activeRoom;

            // 1) upload dulu gambar ke server
            const res = await uploadChatImage({
                file,
                storeId: store_id,
                buyerId: buyer_id,
                user,
            });

            const imageUrl = res.url;
            if (!imageUrl) {
                throw new Error('URL gambar tidak ditemukan dari server');
            }

            // 2) kirim message_type = 'image' via socket
            if (socket) {
                socket.emit('send_message', {
                    store_id,
                    buyer_id,
                    message_type: 'image',
                    content: imageUrl,
                });
            }
        } catch (err) {
            console.error('Failed to send image:', err);
            alert(err.message || 'Gagal mengirim gambar');
        }
    };

    function handleAttachProduct(product) {
        if (!socket || !connected || !activeRoom || !product) return;

        const { store_id, buyer_id } = activeRoom;

        socket.emit('send_message', {
            store_id,
            buyer_id,
            message_type: 'item_preview',
            product_id: product.id,
            content: JSON.stringify({
                kind: 'product',
                product: {
                    id: product.id,
                    store_id: product.store_id,
                    name: product.name,
                    price: product.price,
                    priceFormatted: product.priceFormatted,
                    imageUrl: product.imageUrl,
                    url: product.productUrl || product.url,
                },
            }),
        });
    }

    function handleAttachInvoice(invoice) {
        if (!socket || !connected || !activeRoom || !invoice) return;

        const { store_id, buyer_id } = activeRoom;

        socket.emit('send_message', {
            store_id,
            buyer_id,
            message_type: 'item_preview',
            content: JSON.stringify({
                kind: 'invoice',
                invoice,
            }),
        });
    }

    async function handleOpenInvoiceDetail(invoice) {
        if (!invoice?.order_id || !user) return;

        setInvoiceDetailOpen(true);
        setInvoiceDetailLoading(true);
        setInvoiceDetail(null);

        try {
            const detail = await fetchOrderDetail({
                orderId: invoice.order_id,
                user,
            });
            setInvoiceDetail(detail);
        } catch (err) {
            console.error(err);
            setInvoiceDetail(null);
        } finally {
            setInvoiceDetailLoading(false);
        }
    }

    // 5. Loading / no user
    if (authLoading && !user) {
        return (
            <div className="chat-page">
                <div style={{ margin: 'auto', color: '#6b7280', fontSize: 14 }}>
                    Memuat data pengguna...
                </div>
            </div>
        );
    }

    if (!user) {
        return (
            <div className="chat-page">
                <div style={{ margin: 'auto', color: '#6b7280', fontSize: 14 }}>
                    Anda belum login. Silakan login terlebih dahulu.
                </div>
            </div>
        );
    }

    // 6. Render utama
    const userData = user ? { userId: user.user_id, role: user.role, name: user.name } : null;

    return (
        <>
            <Navbar userData={userData} />
            <div className="chat-page">
                {roomsError && (
                    <div
                        style={{
                            position: 'absolute',
                            top: 8,
                            left: 8,
                            right: 8,
                            zIndex: 10,
                            padding: '8px 12px',
                            background: '#fee2e2',
                            color: '#b91c1c',
                            fontSize: 12,
                            borderRadius: 4,
                        }}
                    >
                        {roomsError}
                    </div>
                )}

                <ChatDetailLayout
                    rooms={rooms}
                    messages={messages}
                    messagesLoading={messagesLoading}
                    activeRoomKey={activeRoomKey}
                    socket={socket}
                    onSelectRoom={handleSelectRoom}
                    onSendMessage={handleSendMessage}
                    onTyping={() => {
                        if (!socket || !activeRoom) return;
                        const { store_id, buyer_id } = activeRoom;
                        socket.emit('typing', {
                            store_id,
                            buyer_id,
                            is_typing: true,
                        });
                    }}
                    typingUser={typingUser}
                    canCreateRoom={isBuyer}
                    storeOptions={storeOptions}
                    storesLoading={storesLoading}
                    onOpenInvoice={handleOpenInvoiceDetail}
                    onCreateRoom={(storeId) => {
                        if (!user || !isBuyer) return;
                        const buyerId = user.user_id ?? user.id;
                        ensureRoom({ storeId, buyerId, user })
                            .then(() => fetchChatRooms({ role: roleUpper, user }))
                            .then((data) => {
                                let roomsData = data || [];
                                roomsData = roomsData.map((room) => ({
                                    ...room,
                                    logo: room.store_logo_path || room.buyer_avatar || null,
                                    dateLabel: formatRoomDateLabel(room.lastMessageAt),
                                }));
                                setRooms(roomsData);
                                const target = roomsData.find(
                                    (r) => Number(r.store_id) === Number(storeId)
                                );
                                if (target) {
                                    setActiveRoomKey({
                                        store_id: target.store_id,
                                        buyer_id: target.buyer_id,
                                    });
                                }
                            })
                            .catch((err) => {
                                console.error('Failed to create room', err);
                                alert(err.message || 'Gagal membuat room');
                            });
                    }}
                    onSendImage={handleSendImage}
                    onOpenProductPicker={() => setProductModalOpen(true)}
                    onOpenInvoicePicker={() => setInvoiceModalOpen(true)}
                    products={products}
                    productsLoading={productsLoading}
                    onProductSearch={setProductSearch}
                />

                <ProductAttachModal
                    isOpen={productModalOpen}
                    onClose={() => setProductModalOpen(false)}
                    storeName={activeRoom?.name || 'Nama Toko'}
                    products={products}
                    loading={productsLoading}
                    onSearch={setProductSearch}
                    onAttach={handleAttachProduct}
                />

                <InvoiceAttachModal
                    error={invoicesError}
                    isOpen={invoiceModalOpen}
                    onClose={() => setInvoiceModalOpen(false)}
                    storeName={activeRoom?.name || 'Nama Toko'}
                    invoices={invoices}
                    loading={invoicesLoading}
                    onAttach={(invoice) => {
                        setInvoiceModalOpen(false);
                        handleAttachInvoice(invoice);
                    }}
                />

                <InvoiceDetailModal
                    isOpen={invoiceDetailOpen}
                    onClose={() => setInvoiceDetailOpen(false)}
                    loading={invoiceDetailLoading}
                    data={invoiceDetail}
                />
            </div>
            <Footer />
        </>
    );
}