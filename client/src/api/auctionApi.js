export async function fetchAuctions(status, cursor = null, search = '') {
    const params = new URLSearchParams({
        status,
        limit: '12',
        search
    })

    if (cursor) params.append('cursor', cursor)

    const response = await fetch(`/api/auctions?${params}`)

    if (!response.ok) {
        const errorData = await response.json().catch(() => ({}))
        if (errorData.code === 'FEATURE_DISABLED') {
            throw new Error('FEATURE_DISABLED: ' + errorData.error)
        }
        throw new Error(`Failed to fetch auctions: ${response.statusText}`)
    }

    const auctionData = await response.json()

    return {
        auctions: auctionData.auctions || [],
        nextCursor: auctionData.next_cursor || null,
        hasMore: auctionData.has_more || false,
        serverTime: auctionData.server_time,
        featureFlags: auctionData.feature_flags || {}
    }
}
