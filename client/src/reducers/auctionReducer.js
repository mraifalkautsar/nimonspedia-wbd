export const AUCTION_ACTIONS = {
    SET_AUCTIONS: 'SET_AUCTIONS',
    APPEND_AUCTIONS: 'APPEND_AUCTIONS',
    UPDATE_BID: 'UPDATE_BID',
    UPDATE_TIMER: 'UPDATE_TIMER',
    REMOVE_ENDED: 'REMOVE_ENDED',
    ADD_STARTED: 'ADD_STARTED',
    CLEAR_AUCTIONS: 'CLEAR_AUCTIONS'
};

export function auctionReducer(state, action) {
    switch (action.type) {
        case AUCTION_ACTIONS.SET_AUCTIONS:
            return action.auctions || [];

        case AUCTION_ACTIONS.APPEND_AUCTIONS:
            return [...state, ...(action.auctions || [])];

        case AUCTION_ACTIONS.UPDATE_BID:
            return state.map(auction =>
                auction.auction_id === action.auction_id
                    ? {
                        ...auction,
                        current_price: action.current_price,
                        total_bidders: action.total_bidders
                    }
                    : auction
            );

        case AUCTION_ACTIONS.UPDATE_TIMER:
            return state.map(auction =>
                auction.auction_id === action.auction_id
                    ? {
                        ...auction,
                        end_time: new Date(action.end_time).toISOString()
                    }
                    : auction
            );

        case AUCTION_ACTIONS.REMOVE_ENDED:
            return state.filter(auction => auction.auction_id !== action.auction_id);

        case AUCTION_ACTIONS.ADD_STARTED:
            return [action.auction, ...state];

        case AUCTION_ACTIONS.CLEAR_AUCTIONS:
            return [];

        default:
            console.warn(`Unknown action type: ${action.type}`);
            return state;
    }
}
