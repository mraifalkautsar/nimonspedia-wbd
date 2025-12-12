import { BrowserRouter, Routes, Route, Navigate } from "react-router-dom";
import AdminLogin from "./pages/AdminLogin";
import AdminDashboard from "./pages/AdminDashboard";
import ProtectedRoute from "./components/common/ProtectedRoute";
import ErrorBoundary from "./components/common/ErrorBoundary";
import SessionTest from "./pages/SessionTest";
import { ChatPage } from "./components/chat/ChatPage";
import AuctionListPage from "./pages/AuctionListPage";
import AuctionDetailPage from "./pages/AuctionDetailPage";
import ReviewModeration from "./pages/ReviewModeration";
import { withFeatureFlag } from "./components/common/withFeatureFlag";
const AuctionListPageWithFlag = withFeatureFlag(
  AuctionListPage,
  "auction_enabled",
  "Lelang",
);
const AuctionDetailPageWithFlag = withFeatureFlag(
  AuctionDetailPage,
  "auction_enabled",
  "Lelang",
);
const ChatPageWithFlag = withFeatureFlag(ChatPage, "chat_enabled", "Chat");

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
          <Route
            path="/admin/reviews"
            element={
              <ProtectedRoute>
                <ReviewModeration />
              </ProtectedRoute>
            }
          />

          {/* Future routes */}
          <Route path="/chat" element={<ChatPage/>} />
          <Route path="/session-test" element={<SessionTest />} />
          <Route path="/auctions" element={<AuctionListPage />} />
          <Route path="/auctions/:id" element={<AuctionDetailPage />} />

          {/* Catch all - redirect to admin */}
          <Route path="*" element={<Navigate to="/admin" replace />} />
        </Routes>
      </BrowserRouter>
    </ErrorBoundary>
  );
}export default App;
