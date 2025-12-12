import { useState, useEffect } from 'react'
import { Link, useLocation } from 'react-router-dom'
import '../styles/Navbar.css'

export function Navbar({ userData }) {
    const location = useLocation()
    const [balance, setBalance] = useState(0)
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false)
    const [profileDropdownOpen, setProfileDropdownOpen] = useState(false)

    const isSeller = userData?.role === 'SELLER'
    const isBuyer = userData?.role === 'BUYER'
    const isLoggedIn = !!userData?.userId

    useEffect(() => {
        if (!isLoggedIn) return

        const fetchBalance = async () => {
            try {
                const res = await fetch('/api/balance', { credentials: 'include' })
                if (res.ok) {
                    const data = await res.json()
                    setBalance(data.balance || 0)
                }
            } catch {
                setBalance(0)
            }
        }

        fetchBalance()
    }, [isLoggedIn])

    useEffect(() => {
        const handleClickOutside = (e) => {
            if (!e.target.closest('.user-profile-wrapper')) {
                setProfileDropdownOpen(false)
            }
        }
        document.addEventListener('click', handleClickOutside)
        return () => document.removeEventListener('click', handleClickOutside)
    }, [])

    const toggleMobileMenu = () => setMobileMenuOpen(!mobileMenuOpen)
    const closeMobileMenu = () => setMobileMenuOpen(false)

    const formatBalance = (amount) => {
        return new Intl.NumberFormat('id-ID').format(amount)
    }

    if (isSeller) {
        return (
            <header className="main-header">
                <button
                    className="mobile-menu-toggle"
                    onClick={toggleMobileMenu}
                    aria-label="Toggle mobile menu"
                    aria-expanded={mobileMenuOpen}
                >
                    <span className="hamburger-icon">
                        <span className="hamburger-line"></span>
                        <span className="hamburger-line"></span>
                        <span className="hamburger-line"></span>
                    </span>
                </button>

                <div className="seller-header-logo">
                    <a href="/" className="logo">nimonspedia</a>
                    <span className="role-badge">Seller</span>
                </div>

                <nav className="seller-nav">
                    <a href="/seller/dashboard">Dashboard</a>
                    <a href="/seller/products">Produk</a>
                    <a href="/seller/orders">Orders</a>
                    <Link to="/auctions" className={location.pathname.startsWith('/auctions') ? 'active' : ''}>Lelang</Link>
                    <Link to="/chat" className={location.pathname.startsWith('/chat') ? 'active' : ''}>Chat</Link>
                </nav>

                <div className="balance-display-seller">
                    <span>Balance:</span>
                    <span>Rp {formatBalance(balance)}</span>
                </div>

                <div className="separator"></div>

                <div className="user-profile-wrapper">
                    <button
                        type="button"
                        className={`user-profile-button ${profileDropdownOpen ? 'active' : ''}`}
                        onClick={() => setProfileDropdownOpen(!profileDropdownOpen)}
                    >
                        <img src="https://placehold.co/26x26" alt="Foto Profil" />
                        <span className="user-name">{userData?.name || 'User'}</span>
                        <svg className="profile-arrow" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <div className={`profile-dropdown ${profileDropdownOpen ? 'active' : ''}`}>
                        <a href="/profile" className="dropdown-item">
                            <svg className="dropdown-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                                <circle cx="12" cy="10" r="4" />
                                <path d="M18 20a6 6 0 0 0-12 0" />
                            </svg>
                            <span>Profile</span>
                        </a>
                        <a href="/logout" className="dropdown-item dropdown-item--logout">
                            <svg className="dropdown-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>

                {mobileMenuOpen && (
                    <div className="mobile-navigation mobile-navigation--active">
                        <div className="mobile-nav-backdrop" onClick={closeMobileMenu}></div>
                        <div className="mobile-nav-container">
                            <div className="mobile-nav-header">
                                <div className="mobile-nav-logo">
                                    <a href="/" className="logo">nimonspedia</a>
                                    <span className="role-badge">Seller</span>
                                </div>
                                <button className="mobile-nav-close" onClick={closeMobileMenu} aria-label="Close mobile menu">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                </button>
                            </div>
                            <div className="mobile-nav-content">
                                <nav className="mobile-nav-menu">
                                    <div className="mobile-nav-section">
                                        <h3 className="mobile-nav-section-title">Navigation</h3>
                                        <a href="/seller/dashboard" className="mobile-nav-link">Dashboard</a>
                                        <a href="/seller/products" className="mobile-nav-link">Produk</a>
                                        <a href="/seller/orders" className="mobile-nav-link">Orders</a>
                                        <Link to="/auctions" className="mobile-nav-link" onClick={closeMobileMenu}>Lelang</Link>
                                        <Link to="/chat" className="mobile-nav-link" onClick={closeMobileMenu}>Chat</Link>
                                    </div>
                                    <div className="mobile-nav-section">
                                        <h3 className="mobile-nav-section-title">Account</h3>
                                        <div className="mobile-nav-user-info">
                                            <img src="https://placehold.co/40x40" alt="Foto Profil" className="mobile-nav-avatar" />
                                            <div className="mobile-nav-user-details">
                                                <span className="mobile-nav-user-name">{userData?.name || 'User'}</span>
                                                <span className="mobile-nav-user-balance">Rp {formatBalance(balance)}</span>
                                            </div>
                                        </div>
                                        <a href="/profile" className="mobile-nav-link">Profile</a>
                                        <a href="/logout" className="mobile-nav-link mobile-nav-link--logout">Logout</a>
                                    </div>
                                </nav>
                            </div>
                        </div>
                    </div>
                )}
            </header>
        )
    }

    if (isBuyer) {
        return (
            <header className="main-header">
                <button
                    className="mobile-menu-toggle"
                    onClick={toggleMobileMenu}
                    aria-label="Toggle mobile menu"
                >
                    <span className="hamburger-icon">
                        <span className="hamburger-line"></span>
                        <span className="hamburger-line"></span>
                        <span className="hamburger-line"></span>
                    </span>
                </button>

                <a href="/" className="logo">nimonspedia</a>

                <Link to="/auctions" className="nav-link">Lelang</Link>
                <Link to="/chat" className="nav-link">Chat</Link>

                <div className="balance-display-buyer">
                    <span>Balance:</span>
                    <span>Rp {formatBalance(balance)}</span>
                </div>

                <div className="separator"></div>

                <div className="user-profile-wrapper">
                    <button
                        type="button"
                        className={`user-profile-button ${profileDropdownOpen ? 'active' : ''}`}
                        onClick={() => setProfileDropdownOpen(!profileDropdownOpen)}
                    >
                        <img src="https://placehold.co/26x26" alt="Foto Profil" />
                        <span className="user-name">{userData?.name || 'User'}</span>
                        <svg className="profile-arrow" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <div className={`profile-dropdown ${profileDropdownOpen ? 'active' : ''}`}>
                        <a href="/profile" className="dropdown-item">
                            <svg className="dropdown-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                                <circle cx="12" cy="10" r="4" />
                                <path d="M18 20a6 6 0 0 0-12 0" />
                            </svg>
                            <span>Profile</span>
                        </a>
                        <a href="/orders" className="dropdown-item">
                            <svg className="dropdown-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                            </svg>
                            <span>Order History</span>
                        </a>
                        <a href="/logout" className="dropdown-item dropdown-item--logout">
                            <svg className="dropdown-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>

                {mobileMenuOpen && (
                    <div className="mobile-navigation mobile-navigation--active">
                        <div className="mobile-nav-backdrop" onClick={closeMobileMenu}></div>
                        <div className="mobile-nav-container">
                            <div className="mobile-nav-header">
                                <div className="mobile-nav-logo">
                                    <a href="/" className="logo">nimonspedia</a>
                                </div>
                                <button className="mobile-nav-close" onClick={closeMobileMenu} aria-label="Close mobile menu">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                </button>
                            </div>
                            <div className="mobile-nav-content">
                                <nav className="mobile-nav-menu">
                                    <div className="mobile-nav-section">
                                        <h3 className="mobile-nav-section-title">Shopping</h3>
                                        <Link to="/auctions" className="mobile-nav-link" onClick={closeMobileMenu}>Lelang</Link>
                                        <Link to="/chat" className="mobile-nav-link" onClick={closeMobileMenu}>Chat</Link>
                                    </div>
                                    <div className="mobile-nav-section">
                                        <h3 className="mobile-nav-section-title">Account</h3>
                                        <div className="mobile-nav-user-info">
                                            <img src="https://placehold.co/40x40" alt="Foto Profil" className="mobile-nav-avatar" />
                                            <div className="mobile-nav-user-details">
                                                <span className="mobile-nav-user-name">{userData?.name || 'User'}</span>
                                                <span className="mobile-nav-user-balance">Rp {formatBalance(balance)}</span>
                                            </div>
                                        </div>
                                        <a href="/profile" className="mobile-nav-link">Profile</a>
                                        <a href="/orders" className="mobile-nav-link">Order History</a>
                                        <a href="/logout" className="mobile-nav-link mobile-nav-link--logout">Logout</a>
                                    </div>
                                </nav>
                            </div>
                        </div>
                    </div>
                )}
            </header>
        )
    }

    return (
        <header className="main-header">
            <a href="/" className="logo">nimonspedia</a>
            <div className="auth-buttons">
                <a href="/login" className="btn btn-outline">Masuk</a>
                <a href="/register" className="btn btn-primary">Daftar</a>
            </div>
        </header>
    )
}
