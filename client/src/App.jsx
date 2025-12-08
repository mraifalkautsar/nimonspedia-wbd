import { BrowserRouter, Routes, Route } from 'react-router-dom'
import AdminLogin from './pages/AdminLogin'
import AdminDashboard from './pages/AdminDashboard'

function App() {
    return (
        <BrowserRouter basename="/app">
            <Routes>
                {/* Admin routes */}
                <Route path="/login" element={<AdminLogin />} />
                <Route path="/admin" element={<AdminDashboard />} />
                
                {/* Future routes */}
                {/* <Route path="/chat" element={<ChatPage />} /> */}
                {/* <Route path="/auction" element={<AuctionPage />} /> */}
            </Routes>
        </BrowserRouter>
    )
}

export default App
