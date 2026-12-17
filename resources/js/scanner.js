import jsQR from 'jsqr'

const button = document.getElementById('scan')
const message = document.getElementById('scan-message')
const video = document.querySelector('video')
const canvas = document.createElement('canvas')
const context = canvas.getContext('2d', { willReadFrequently: true })

function stop() {
    video.srcObject?.getTracks().forEach((track) => track.stop())
    video.srcObject = null
    video.hidden = true
    button.textContent = 'Pindai QR'
}

function read(source, width, height) {
    if (!width || !height) return false
    const ratio = Math.min(1, 1200 / Math.max(width, height))
    canvas.width = width * ratio
    canvas.height = height * ratio
    context.drawImage(source, 0, 0, canvas.width, canvas.height)
    const image = context.getImageData(0, 0, canvas.width, canvas.height)
    const result = jsQR(image.data, image.width, image.height)
    const token = result?.data.match(/\/petugas\/validasi\/([a-f0-9-]{36})$/i)?.[1]
    if (!token) return false
    stop()
    location.assign(button.dataset.url + '/' + token)
    return true
}

function frame() {
    if (!video.srcObject) return
    if (!read(video, video.videoWidth, video.videoHeight)) setTimeout(frame, 250)
}

button.onclick = async () => {
    if (video.srcObject) return stop()
    message.textContent = ''
    try {
        video.srcObject = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'environment' },
        })
        video.hidden = false
        await video.play()
        button.textContent = 'Hentikan'
        frame()
    } catch {
        stop()
        message.textContent =
            'Kamera tidak tersedia. Gunakan HTTPS dan izinkan akses kamera, atau pilih gambar QR.'
    }
}

document.getElementById('qr-file').onchange = async (event) => {
    const file = event.target.files[0]
    if (!file) return
    stop()
    try {
        const image = await createImageBitmap(file)
        const found = read(image, image.width, image.height)
        image.close()
        if (!found) message.textContent = 'QR tiket tidak terbaca. Pilih gambar yang lebih jelas.'
    } catch {
        message.textContent = 'Gambar tidak dapat dibuka.'
    }
    event.target.value = ''
}
window.addEventListener('pagehide', stop)
