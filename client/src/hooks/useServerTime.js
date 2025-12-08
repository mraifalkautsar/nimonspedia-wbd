import { useState, useEffect } from 'react'

const BROADCAST_CHANNEL = 'auction_time_sync'

export function useServerTime() {
    const [timeOffset, setTimeOffset] = useState(0)
    const [lastSync, setLastSync] = useState(Date.now())

    useEffect(() => {
        let channel = null
        
        try {
            channel = new BroadcastChannel(BROADCAST_CHANNEL)
            
            channel.onmessage = (event) => {
                if (event.data.type === 'TIME_OFFSET_UPDATE') {
                    setTimeOffset(event.data.offset)
                    setLastSync(Date.now())
                }
            }
        } catch (e) {
            console.warn('BroadcastChannel not supported')
        }
        
        return () => {
            if (channel) {
                channel.close()
            }
        }
    }, [])

    const updateOffset = (serverTimeString) => {
        const clientTime = Date.now()
        const serverTime = new Date(serverTimeString).getTime()
        
        if (!isNaN(serverTime)) {
            const newOffset = serverTime - clientTime
            
            setTimeOffset(newOffset)
            setLastSync(clientTime)
            
            try {
                const channel = new BroadcastChannel(BROADCAST_CHANNEL)
                channel.postMessage({
                    type: 'TIME_OFFSET_UPDATE',
                    offset: newOffset,
                    timestamp: clientTime
                })
                channel.close()
            } catch (e) {
                console.warn('BroadcastChannel not available')
            }
        }
    }

    const getCurrentTime = () => Date.now() + timeOffset

    return { timeOffset, updateOffset, getCurrentTime, lastSync }
}
