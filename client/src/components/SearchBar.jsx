export function SearchBar({ value, onChange, placeholder }) {
    const handleClear = () => {
        onChange('')
    }

    return (
        <div className="search-bar">
            <input
                type="text"
                value={value}
                onChange={(e) => onChange(e.target.value)}
                placeholder={placeholder}
                className="search-input"
            />
            {value && (
                <button
                    onClick={handleClear}
                    className="clear-btn"
                >
                    x
                </button>
            )}
        </div>
    )
}
