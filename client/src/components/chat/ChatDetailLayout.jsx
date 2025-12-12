import React, { useState, useRef, useEffect } from 'react';
import { ProductMessageCard } from './ProductMessageCard';
import { InvoiceMessageCard } from './InvoiceMessageCard';
import { InvoiceDetailModal } from './InvoiceDetailModal';

import '../../styles/chat.css';

export function ChatDetailLayout({
    rooms,
    messages,
    messagesLoading = false,
    activeRoomKey,
    onSelectRoom,
    onSendMessage,
    onTyping,
    typingUser,
    socket,
    canCreateRoom = false,
    storeOptions = [],
    storesLoading = false,
    onCreateRoom,
    onSendImage,
    onOpenInvoice,
    onOpenInvoicePicker,
    onOpenProductPicker,
    products = [],
    productsLoading = false,
    onProductSearch,
}) {
    const activeRoom =
        rooms.find(
            (r) =>
                activeRoomKey &&
                Number(r.store_id) === Number(activeRoomKey.store_id) &&
                Number(r.buyer_id) === Number(activeRoomKey.buyer_id)
        ) || null;

    const [showCreateDropdown, setShowCreateDropdown] = useState(false);
    const [searchTerm, setSearchTerm] = useState('');
    const [debouncedSearch, setDebouncedSearch] = useState('');

    const isSellerView = rooms.some((r) =>
        (r.roleLabel || '').toLowerCase() === 'pembeli'
    );
    // filter rooms:
    // - kalau seller → pakai buyer_name kalau ada
    // - fallback ke name supaya behaviour lama tetap jalan
    const filteredRooms = rooms.filter((room) => {
        if (!searchTerm.trim()) return true;

        const buyerName =
            room.buyer_name || room.buyerName || ''; // support beberapa versi field
        const baseName = buyerName || room.name || '';

        return baseName.toLowerCase().includes(debouncedSearch.toLowerCase());
    });

    // Sort filtered rooms by last_message_at DESC
    const sortedFilteredRooms = [...filteredRooms].sort((a, b) => {
        const aTime = a.lastMessageAt ? new Date(a.lastMessageAt).getTime() : 0;
        const bTime = b.lastMessageAt ? new Date(b.lastMessageAt).getTime() : 0;
        return bTime - aTime;
    });

    const hasNoRooms = rooms.length === 0;
    const hasNoSearchResults = searchTerm.trim() && filteredRooms.length === 0;

    useEffect(() => {
        const timer = setTimeout(() => {
            setDebouncedSearch(searchTerm);
        }, 300);

        return () => clearTimeout(timer);
    }, [searchTerm]);

    return (
        <div className="chat-page">
            <div className="chat-popup">
                <aside className="chat-popup__sidebar">
                    <div className="chat-popup__sidebar-header">
                        <button
                            className="chat-sidebar-back"
                            aria-label="Kembali"
                            onClick={() => window.history.back()}
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="lucide lucide-chevron-left-icon lucide-chevron-left"> <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>

                        <span className="chat-popup__sidebar-title">
                            Chat{rooms.length ? ` (${rooms.length})` : ''}
                        </span>

                        {canCreateRoom && (
                            <div className="chat-create-room">
                                <button
                                    type="button"
                                    className="chat-create-room__button"
                                    onClick={() => setShowCreateDropdown((prev) => !prev)}
                                >
                                    + Chat Baru
                                </button>

                                {showCreateDropdown && (
                                    <div className="chat-create-room__dropdown">
                                        {storesLoading ? (
                                            <div className="chat-create-room__item chat-create-room__item--disabled">
                                                Memuat toko...
                                            </div>
                                        ) : (storeOptions || []).length === 0 ? (
                                            <div className="chat-create-room__item chat-create-room__item--disabled">
                                                Tidak ada toko
                                            </div>
                                        ) : (
                                            storeOptions.map((store) => (
                                                <button
                                                    key={store.store_id}
                                                    type="button"
                                                    className="chat-create-room__item"
                                                    onClick={() => {
                                                        setShowCreateDropdown(false);
                                                        onCreateRoom?.(store.store_id);
                                                    }}
                                                >
                                                    {store.store_name}
                                                </button>
                                            ))
                                        )}
                                    </div>
                                )}
                            </div>
                        )}
                    </div>

                    {/* SEARCH BOX – buyer bisa search toko dari daftar room yang ada */}
                    <div className="chat-sidebar-search">
                        <input
                            type="text"
                            className="chat-sidebar-search__input"
                            placeholder={isSellerView ? 'Cari pembeli...' : 'Cari toko...'}
                            value={searchTerm}
                            onChange={(e) => setSearchTerm(e.target.value)}
                        />
                    </div>

                    {/* LIST ROOM – pakai sortedFilteredRooms */}
                    <div className="chat-list">
                        {hasNoRooms && canCreateRoom ? (
                            <div className="chat-empty-state">
                                <p style={{ color: '#6b7280', fontSize: '14px', textAlign: 'center', marginBottom: '12px' }}>
                                    Belum ada percakapan
                                </p>
                                <button
                                    type="button"
                                    className="chat-create-room__button"
                                    onClick={() => setShowCreateDropdown(true)}
                                    style={{ margin: '0 auto', display: 'block' }}
                                >
                                    + Mulai Chat
                                </button>
                            </div>
                        ) : hasNoSearchResults ? (
                            <div className="chat-empty-search">
                                {canCreateRoom
                                    ? 'Tidak terdapat toko dengan kata kunci tersebut, silakan gunakan kata kunci lain.'
                                    : 'Tidak terdapat pembeli dengan kata kunci tersebut, silakan gunakan kata kunci lain.'}
                            </div>
                        ) : (
                            sortedFilteredRooms.map((room) => (
                                <ChatListItem
                                    key={`${room.store_id}-${room.buyer_id}`}
                                    room={room}
                                    selected={
                                        activeRoomKey &&
                                        Number(room.store_id) === Number(activeRoomKey.store_id) &&
                                        Number(room.buyer_id) === Number(activeRoomKey.buyer_id)
                                    }
                                    onClick={() => onSelectRoom(room)}
                                />
                            ))
                        )}
                    </div>
                </aside>

                {/* PANEL KANAN */}
                <section className="chat-popup__panel">
                    <ChatPanelHeader room={activeRoom} />
                    <ChatThread messages={messages} messagesLoading={messagesLoading} activeRoom={activeRoom} socket={socket} onOpenInvoice={onOpenInvoice} typingUser={typingUser}/>
                    <ChatInput
                        disabled={!activeRoom}
                        onTyping={onTyping}
                        onSend={(text) => {
                            if (!text.trim()) return;
                            onSendMessage?.(text);
                        }}
                        onSendImage={onSendImage}
                        onOpenProductPicker={onOpenProductPicker}
                        onOpenInvoicePicker={onOpenInvoicePicker}
                    />
                </section>
            </div>
        </div>
    );
}

// list item (kiri)

function ChatListItem({ room, selected, onClick }) {
    const { name, roleLabel, dateLabel, lastMessage, unreadCount } = room;

    // Nama yang ditampilkan di LIST (sidebar)
    const rawName = name || '';
    const displayName =
        rawName.length > 15 ? `${rawName.slice(0, 15)}…` : rawName;

    // Batasi preview max 50 karakter
    const rawPreview = lastMessage || '';
    const previewText =
        rawPreview.length > 50 ? `${rawPreview.slice(0, 50)}…` : rawPreview;
    
    const unread = room.unread_count != null ? room.unread_count : room.unreadCount || 0;

    const classes = [
        'chat-list-item',
        unread > 0 ? 'chat-list-item--unread' : 'chat-list-item--read',
        selected ? 'chat-list-item--selected' : '',
    ]
        .filter(Boolean)
        .join(' ');

    return (
        <div className={classes} onClick={onClick}>
            <div className="chat-list-item__avatar-wrapper">
                {room.logo ? (
                    <img
                        src={room.logo}
                        alt={room.name}
                        className="chat-list-item__avatar-img"
                        onError={(e) => {
                            e.target.style.display = 'none';
                        }}
                    />
                ) : (
                    <div className="chat-list-item__avatar-fallback">
                        {room.name?.charAt(0)?.toUpperCase()}
                    </div>
                )}
            </div>
            <div className="chat-list-item__content">
                <div className="chat-list-item__header">
                    <div
                        className={
                            unread > 0
                                ? 'chat-list-item__name'
                                : 'chat-list-item__name chat-list-item__name--normal'
                        }
                    >
                        {displayName}
                    </div>
                    {roleLabel && (
                        <div className="chat-list-item__badge">
                            <span className="chat-list-item__badge-text">{roleLabel}</span>
                        </div>
                    )}
                    <div className="chat-list-item__date">{dateLabel}</div>
                </div>
                <div className="chat-list-item__preview-row">
                    <div className="chat-list-item__preview">{previewText}</div>
                    {unread > 0 && (
                        <div className="chat-list-item__unread-dot-wrap">
                            <div className="chat-list-item__unread-dot">
                                <span className="chat-list-item__unread-dot-text">
                                    {unread}
                                </span>
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}

// header kanan
function ChatPanelHeader({ room }) {
    const rawName = room?.name || '';
    const headerName =
        rawName.length > 50 ? `${rawName.slice(0, 50)}…` : rawName;

    return (
        <div className="chat-panel-header">
            {room ? (
                <div className="chat-panel-header__info">
                    <div className="chat-panel-header__avatar-wrapper">
                        {room.logo ? (
                            <img
                                src={room.logo}
                                alt={room.name}
                                className="chat-panel-header__avatar-img"
                                onError={(e) => {
                                    e.target.style.display = 'none';
                                }}
                            />
                        ) : (
                            <div className="chat-panel-header__avatar-fallback">
                                {room.name?.charAt(0)?.toUpperCase()}
                            </div>
                        )}
                    </div>
                    <div className="chat-panel-header__text">
                        <div className="chat-panel-header__name">{headerName}</div>
                        {room.roleLabel && (
                            <div className="chat-panel-header__badge">
                                <span className="chat-panel-header__badge-text">
                                    {room.roleLabel}
                                </span>
                            </div>
                        )}
                    </div>
                </div>
            ) : (
                <span className="chat-panel-header__name">
                    Pilih chat di sebelah kiri
                </span>
            )}
        </div>
    );
}

function handleAttachInvoice(invoice) {
	if (!socket || !activeRoom || !user) return;

	socket.emit('send_message', {
		store_id: activeRoom.store_id,
		buyer_id: activeRoom.buyer_id,
		message_type: 'item_preview',
		content: JSON.stringify({
			kind: 'invoice',
			invoice,
		}),
	});
}

function ChatThread({ messages, messagesLoading = false, activeRoom, socket, onOpenInvoice, typingUser }) {
	const containerRef = useRef(null);
    const prevHeightRef = useRef(0);
    const wasAtBottomRef = useRef(true);
    const didInitialScrollRef = useRef(false);

	const handleScroll = () => {
		const el = containerRef.current;
		if (!el || !socket || !activeRoom) return;

		if (el.scrollTop <= 0 && messages.length > 0) {
            prevHeightRef.current = el.scrollHeight;
			const oldest = messages[0];
			socket.emit('load_older_messages', {
				store_id: activeRoom.store_id,
				buyer_id: activeRoom.buyer_id,
				before: oldest.id,
			});
		}

        // Track if user is at bottom (within 100px threshold)
        const threshold = 100;
        const isAtBottom = el.scrollHeight - el.scrollTop - el.clientHeight < threshold;
        wasAtBottomRef.current = isAtBottom;
	};

	// Auto-scroll to bottom ONLY when at bottom or on initial load
	useEffect(() => {
		if (!containerRef.current) return;
		const el = containerRef.current;
        if (wasAtBottomRef.current || !didInitialScrollRef.current) {
		    el.scrollTop = el.scrollHeight;
            if (messages.length > 0 && !didInitialScrollRef.current) {
                didInitialScrollRef.current = true;
            }
        }
	}, [messages]);

    useEffect(() => {
        didInitialScrollRef.current = false;
        wasAtBottomRef.current = true;
    }, [activeRoom?.store_id, activeRoom?.buyer_id]);

    useEffect(() => {
        const el = containerRef.current;
        if (!el) return;

        const oldHeight = prevHeightRef.current;
        if (oldHeight > 0) {
            const newHeight = el.scrollHeight;
            el.scrollTop = newHeight - oldHeight;
            prevHeightRef.current = 0;
      }
    }, [messages]);

    return (
        <div className="chat-thread" ref={containerRef} onScroll={handleScroll}>
            <div className="chat-thread__inner">
                {messagesLoading ? (
                    <div className="chat-thread__loading">
                        <div className="chat-loading-skeleton">
                            <div className="chat-skeleton-bubble chat-skeleton-bubble--left"></div>
                            <div className="chat-skeleton-bubble chat-skeleton-bubble--right"></div>
                            <div className="chat-skeleton-bubble chat-skeleton-bubble--left"></div>
                        </div>
                    </div>
                ) : (
                    <div className="chat-thread__messages">
                        {messages.map((msg, index) => {
                        const prev = index > 0 ? messages[index - 1] : null;
                        const showDate =
                            !prev || prev.dateKey !== msg.dateKey; // cuma kalau beda hari

                        return (
                            <React.Fragment key={msg.id}>
                                {showDate && msg.dateLabel && (
                                    <div className="chat-thread__date">{msg.dateLabel}</div>
                                )}
                                <div
                                    className={
                                        msg.side === 'sender'
                                            ? 'chat-thread__bubble-row--left'
                                            : 'chat-thread__bubble-row--right'
                                    }
                                >
                                    <ChatMessageBubble
                                        side={msg.side}
                                        text={msg.text}
                                        time={msg.time}
                                        status={msg.status}
                                        messageType={msg.messageType}
                                        imageUrl={msg.imageUrl}
                                        content={msg.content}
                                        onOpenInvoice={onOpenInvoice}
                                    />
                                </div>
                            </React.Fragment>
                        );
                    })}
                    {typingUser && (
                        <div className="chat-typing-indicator" style={{ padding: '8px 12px' }}>
                            <span style={{ fontStyle: 'italic', color: '#666', fontSize: '14px' }}>
                                {typingUser} sedang mengetik...
                            </span>
                        </div>
                    )}
                </div>
                )}
            </div>
        </div>
    );
}


/* bubble */
function ChatMessageBubble({ side, text, time, status, messageType, imageUrl, content, onOpenInvoice }) {
	const classes = [
		'chat-bubble',
		side === 'sender' ? 'chat-bubble--sender' : 'chat-bubble--receiver',
	].join(' ');

	const isMine = side === 'receiver';

	let statusText = '';
	if (status === 'sent') statusText = '✓';
	if (status === 'delivered') statusText = '✓✓';
	if (status === 'read') statusText = '✓✓';

	let preview = null;
    let product = null;
    let invoice = null;
	if (messageType === 'item_preview' && content) {
		try {
			preview = JSON.parse(content);
			if (preview?.kind === 'product') {
				product = preview.product;
			}
		} catch (e) {}
	}

	const kind = preview?.kind;
    if ((messageType === 'invoice_preview' || messageType === 'invoice') && content) {
		try {
			const parsed = JSON.parse(content);
			invoice = parsed?.invoice || parsed || null;
		} catch (e) {}
	}

	return (
		<div className={classes}>
			<div className="chat-bubble__inner">
				<div className="chat-bubble__text-wrap">
					{messageType === 'image' && imageUrl ? (
						<img
							src={imageUrl}
							alt="Chat image"
							style={{
								maxWidth: '250px',
								maxHeight: '250px',
								borderRadius: '8px',
								display: 'block',
							}}
							onError={(e) => {
								e.target.style.display = 'none';
								e.target.parentElement.innerHTML =
									'<p style="color: #999;">Gambar tidak dapat dimuat</p>';
							}}
						/>
					) : messageType === 'item_preview' && product ? (
						<ProductMessageCard product={product} />
					) : (messageType === 'invoice_preview' || messageType === 'invoice') && invoice ? (
						<InvoiceMessageCard invoice={invoice} onOpenInvoice={onOpenInvoice} />
					) : (
						<p className="chat-bubble__text">{text}</p>
					)}
				</div>

				<div className="chat-bubble__meta">
					<span className="chat-bubble__time">{time}</span>
					{isMine && statusText && (
						<span
							className={
								'chat-bubble__status' +
								(status === 'read' ? ' chat-bubble__status--read' : '')
							}
						>
							{statusText}
						</span>
					)}
				</div>
			</div>
		</div>
	);
}

/* input */
function ChatInput({ disabled, onSend, onTyping, onSendImage, onOpenProductPicker, onOpenInvoicePicker }) {
    const [value, setValue] = useState('');
    const [showAttachMenu, setShowAttachMenu] = useState(false);
    const typingTimeoutRef = useRef(null);

    const submit = () => {
        if (!value.trim() || disabled) return;
        onSend?.(value.trim());
        setValue('');
    };

    const handleSubmit = (e) => {
        e?.preventDefault();
        submit();
    };

    const handleKeyDown = (e) => {
        // Enter = kirim, Shift+Enter = newline
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            submit();
        }
    };

    const toggleAttach = () => {
        if (disabled) return;
        setShowAttachMenu((prev) => !prev);
    };

    const handleAttachClick = (type) => {
        if (disabled) return;

        if (type === 'image') {
            setShowAttachMenu(false);
            if (fileInputRef.current) {
                fileInputRef.current.click();
            }
            return;
        }

        if (type === 'product') {
            setShowAttachMenu(false);
            onOpenProductPicker?.();
            return;
        }

        if (type === 'invoice') {
            setShowAttachMenu(false);
            onOpenInvoicePicker?.();
            return;
        }

        console.log('Attach type:', type);
        setShowAttachMenu(false);
    };

    const fileInputRef = useRef(null);

    const handleFileChange = (e) => {
        const file = e.target.files && e.target.files[0];
        if (!file) return;
        if (disabled || !onSendImage) return;
        onSendImage(file);
        e.target.value = '';
    };

    return (
        <form className="chat-input" onSubmit={handleSubmit}>
            <div className="chat-input__field">
                <input
                    type="text"
                    className="chat-input__input"
                    placeholder={disabled ? 'Pilih chat dulu...' : 'Tulis pesan ...'}
                    value={value}
                    onChange={(e) => {
                        setValue(e.target.value);
                        
                        if (onTyping && !disabled) {
                            if (typingTimeoutRef.current) {
                                clearTimeout(typingTimeoutRef.current);
                            }
                            onTyping();
                            typingTimeoutRef.current = setTimeout(() => {
                                typingTimeoutRef.current = null;
                            }, 500);
                        }
                    }}                    
                    onKeyDown={handleKeyDown}
                    disabled={disabled}
                />

                <input
                    type="file"
                    accept="image/*"
                    ref={fileInputRef}
                    style={{ display: 'none' }}
                    onChange={handleFileChange}
                />

                <div className="chat-input__attach-wrap">
                    <button
                        type="button"
                        className="chat-input__attach-icon"
                        disabled={disabled}
                        aria-label="Lampirkan"
                        onClick={toggleAttach}
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-plus-icon lucide-circle-plus"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>
                    </button>

                    {showAttachMenu && (
                        <div className="chat-attach-menu">
                            <div className="chat-attach-menu__list">
                                <button
                                    type="button"
                                    className="chat-attach-menu__item"
                                    onClick={() => handleAttachClick('product')}
                                >
                                    <span className="chat-attach-menu__icon chat-attach-menu__icon--blue">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="lucide lucide-tag-icon lucide-tag"><path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/></svg>
                                    </span>
                                    <span className="chat-attach-menu__label">Produk</span>
                                </button>

                                <button
                                    type="button"
                                    className="chat-attach-menu__item"
                                    onClick={() => handleAttachClick('image')}
                                >
                                    <span className="chat-attach-menu__icon chat-attach-menu__icon--orange">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="lucide lucide-image-icon lucide-image"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>                         
                                    </span>
                                    <span className="chat-attach-menu__label">Image</span>
                                </button>

                                <button
                                    type="button"
                                    className="chat-attach-menu__item"
                                    onClick={() => handleAttachClick('invoice')}
                                >
                                    <span className="chat-attach-menu__icon chat-attach-menu__icon--purple">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="lucide lucide-receipt-text-icon lucide-receipt-text"><path d="M13 16H8"/><path d="M14 8H8"/><path d="M16 12H8"/><path d="M4 3a1 1 0 0 1 1-1 1.3 1.3 0 0 1 .7.2l.933.6a1.3 1.3 0 0 0 1.4 0l.934-.6a1.3 1.3 0 0 1 1.4 0l.933.6a1.3 1.3 0 0 0 1.4 0l.933-.6a1.3 1.3 0 0 1 1.4 0l.934.6a1.3 1.3 0 0 0 1.4 0l.933-.6A1.3 1.3 0 0 1 19 2a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1 1.3 1.3 0 0 1-.7-.2l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.934.6a1.3 1.3 0 0 1-1.4 0l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-1.4 0l-.934-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-.7.2 1 1 0 0 1-1-1z"/></svg>
                                    </span>
                                    <span className="chat-attach-menu__label">Invoice</span>
                                </button>
                            </div>
                        </div>
                    )}
                </div>
            </div>

            <button
                type="submit"
                className="chat-input__send"
                disabled={disabled}
                aria-label="Kirim"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="lucide lucide-send-horizontal-icon lucide-send-horizontal"
                >
                    <path d="M3.714 3.048a.498.498 0 0 0-.683.627l2.843 7.627a2 2 0 0 1 0 1.396l-2.842 7.627a.498.498 0 0 0 .682.627l18-8.5a.5.5 0 0 0 0-.904z" />
                    <path d="M6 12h16" />
                </svg>
            </button>
        </form>
    );
}