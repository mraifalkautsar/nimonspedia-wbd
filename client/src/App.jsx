import { BrowserRouter, Routes, Route } from 'react-router-dom'
import HomePage from './pages/HomePage'
import AuctionListPage from './pages/AuctionListPage'

function App() {
    return (
        <BrowserRouter>
            <Routes>
                {/* <Route path="/" element={<HomePage />} /> */}
                {/* <Route path="/auctions" element={<AuctionListPage />} /> */}
                {/* Future routes */}
                {/* <Route path="/auctions/:id" element={<AuctionDetailPage />} /> */}
                {/* <Route path="/chat" element={<ChatPage />} /> */}
                {/* <Route path="/admin" element={<AdminDashboard />} /> */}
            </Routes>
        </BrowserRouter>
    )
}

export default App
