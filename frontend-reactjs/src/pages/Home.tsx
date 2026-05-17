import { Button } from "@/components/ui/button"
import useFcmToken from "@/hooks/useFcmToken"
import { useEffect, useState } from "react"

const Home = () => {
  const { token, notificationPermissionStatus } = useFcmToken()
  const [isNotificationSending, setIsNotificationSending] = useState(false)

  useEffect(() => {
    const saveFcmToken = async () => {
      if (!token) return

      try {
        await fetch("http://127.0.0.1:8000/api/fcm/token", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
          },
          body: JSON.stringify({
            token,
            platform: "web",
          }),
        })
      } catch (error) {
        console.error("Error saving FCM token:", error)
      }
    }

    saveFcmToken()
  }, [token])

  const handleTestNotification = async () => {
    setIsNotificationSending(true)
    await fetch("http://127.0.0.1:8000/api/notifications/send", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
    })
    setIsNotificationSending(false)
  }

  return (
    <div className="flex min-h-svh items-center justify-center">
      <div className="flex min-w-0 flex-col gap-4 text-sm leading-loose">
        <div className="text-center">
          <h1 className="text-6xl font-medium">
            Firebase Cloud - Web Push Notification
          </h1>
          {notificationPermissionStatus === "granted" ? (
            <p>Permission to receive notifications has been granted.</p>
          ) : notificationPermissionStatus !== null ? (
            <p>
              You have not granted permission to receive notifications. Please
              enable notifications in your browser settings.
            </p>
          ) : null}
          <Button
            className="mt-10 cursor-pointer"
            size="lg"
            onClick={handleTestNotification}
            disabled={notificationPermissionStatus !== "granted"}
          >
            {isNotificationSending ? "Sending..." : "Send Notification"}
          </Button>
        </div>
      </div>
    </div>
  )
}

export default Home
