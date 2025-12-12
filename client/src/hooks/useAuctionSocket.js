import { useEffect, useRef, useState } from 'react'
import { io } from 'socket.io-client'

export function useAuctionSocket() {
    const socketRef = useRef(null)
    const [connected, setConnected] = useState(false)
    const [userData, setUserData] = useState(null)

    useEffect(() => {
        const socketUrl = window.location.origin;
        
        const socket = io(socketUrl, {
            path: '/socket.io',
            withCredentials: true,
            transports: ['websocket', 'polling']
        })

        socket.on('connect', () => {
            console.log('WebSocket connected:', socket.id)
            setConnected(true)
        })

        socket.on('authenticated', (data) => {
            console.log('User authenticated:', data)
            setUserData(data)
        })

        socket.on('disconnect', () => {
            console.log('WebSocket disconnected')
            setConnected(false)
            setUserData(null)
        })

        socket.on('connect_error', (error) => {
            console.error('WebSocket error:', error.message)
        })

        socketRef.current = socket

        if (typeof window !== 'undefined') {
            window.__socket = socket
        }

        return () => {
            socket.disconnect()
        }
    }, [])

    const onAuctionStarted = (callback) => {
        if (!socketRef.current) return () => { }

        socketRef.current.on('auction_started', callback)

        return () => {
            socketRef.current?.off('auction_started', callback)
        }
    }

    const onAuctionEnded = (callback) => {
        if (!socketRef.current) return () => { }

        socketRef.current.on('auction_ended', callback)

        return () => {
            socketRef.current?.off('auction_ended', callback)
        }
    }

    const onNewBid = (callback) => {
        if (!socketRef.current) return () => { }

        socketRef.current.on('new_bid', callback)

        return () => {
            socketRef.current?.off('new_bid', callback)
        }
    }

    const onAuctionListUpdate = (callback) => {
        if (!socketRef.current) return () => { }

        socketRef.current.on('auction_list_update', callback)

        return () => {
            socketRef.current?.off('auction_list_update', callback)
        }
    }

    const onTimerUpdate = (callback) => {
        if (!socketRef.current) return () => { }

        socketRef.current.on('timer_update', callback)

        return () => {
            socketRef.current?.off('timer_update', callback)
        }
    }

    return {
        connected,
        socket: socketRef.current,
        userData,
        onAuctionStarted,
        onAuctionEnded,
        onNewBid,
        onAuctionListUpdate,
        onTimerUpdate
    }
}
