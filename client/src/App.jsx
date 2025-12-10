import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom'
import AdminLogin from './pages/AdminLogin'
import AdminDashboard from './pages/AdminDashboard'
import ProtectedRoute from './components/common/ProtectedRoute'
import ErrorBoundary from './components/common/ErrorBoundary'
import SessionTest from './pages/SessionTest'
import { ChatPage } from './components/chat/ChatPage'
import AuctionListPage from './pages/AuctionListPage'
import AuctionDetailPage from './pages/AuctionDetailPage'
import ReviewModeration from './pages/ReviewModeration'

function App() {
    return (
        <ErrorBoundary>
            <BrowserRouter basename="/app">
                <Routes>
                    {/* Redirect root to dashboard */}
                    <Route path="/" element={<Navigate to="/admin" replace />} />
                    
                    {/* Public routes */}
                    <Route path="/login" element={<AdminLogin />} />
                    
                    {/* Protected admin routes */}
                    <Route
                        path="/admin"
                        element={
                            <ProtectedRoute>
                                <AdminDashboard />
                            </ProtectedRoute>
                        }
                    />
                    
                    {/* Future routes */}
                    <Route path="/chat" element={<ChatPage/>} />
                    <Route path="/session-test" element={<SessionTest/>} />
                    <Route path="/auctions" element={<AuctionListPage />} />
                    <Route path="/auctions/:id" element={<AuctionDetailPage />} />
                    <Route path="/admin/reviews" element={<ReviewModeration />} />
                    
                    {/* Catch all - redirect to admin */}
                    <Route path="*" element={<Navigate to="/admin" replace />} />
                </Routes>
            </BrowserRouter>
        </ErrorBoundary>
    )
}export default App
