/**
 * Pagination component for cursor-based pagination
 * Uses keyset pagination with cursors instead of offset-based pagination
 */
export default function Pagination({ hasNext, hasPrevious, onNext, onPrevious, isLoading }) {
  return (
    <div className="pagination">
      <div className="pagination-mobile">
        <button onClick={onPrevious} disabled={!hasPrevious || isLoading} className="btn">
          Previous
        </button>
        <button onClick={onNext} disabled={!hasNext || isLoading} className="btn btn--muted">
          Next
        </button>
      </div>

      <div className="pagination-desktop">
        <div className="pagination-info">
          <p>{isLoading ? <span>Loading...</span> : <span>Showing results with cursor-based pagination</span>}</p>
        </div>

        <div className="pagination-controls" aria-label="Pagination">
          <button onClick={onPrevious} disabled={!hasPrevious || isLoading} className="icon-btn">
            <span className="sr-only">Previous</span>
            ‹
          </button>
          <button onClick={onNext} disabled={!hasNext || isLoading} className="icon-btn">
            <span className="sr-only">Next</span>
            ›
          </button>
        </div>
      </div>
    </div>
  )
}
