/**
 * LoadingState component - Skeleton loader for user table
 * Displays animated placeholders while data is loading
 */
export default function LoadingState({ rows = 5 }) {
  return (
    <div className="loading-state">
      {Array.from({ length: rows }).map((_, index) => (
        <div key={index} className="loading-row">
          <div className="loading-cell loading-id" />
          <div className="loading-cell loading-name" />
          <div className="loading-cell loading-email" />
          <div className="loading-cell loading-role" />
          <div className="loading-cell loading-balance" />
          <div className="loading-cell loading-date" />
          <div className="loading-cell loading-action" />
        </div>
      ))}
    </div>
  )
}
