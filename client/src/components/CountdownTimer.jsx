import { useState, useEffect } from 'react'

export function CountdownTimer({ endTime, timeOffset = 0 }) {
    const [timeLeft, setTimeLeft] = useState(null)

    useEffect(() => {
        if (!endTime) {
            setTimeLeft(null)
            return
        }

        const calculateTimeLeft = () => {
            const now = Date.now() + timeOffset
            const end = new Date(endTime).getTime()
            return Math.max(0, Math.floor((end - now) / 1000))
        }

        setTimeLeft(calculateTimeLeft())

        const interval = setInterval(() => {
            setTimeLeft(calculateTimeLeft())
        }, 1000)

        return () => clearInterval(interval)
    }, [endTime, timeOffset])

    if (timeLeft === null) return <span className="timer waiting">Menunggu bid</span>
    if (timeLeft === 0) return <span className="timer ended">Berakhir</span>

    const hours = Math.floor(timeLeft / 3600)
    const minutes = Math.floor((timeLeft % 3600) / 60)
    const seconds = timeLeft % 60

    const formatted = hours > 0
        ? `${hours}j ${minutes}m ${seconds}d`
        : minutes > 0
            ? `${minutes}m ${seconds}d`
            : `${seconds}d`

    return <span className="timer">{formatted}</span>
}
