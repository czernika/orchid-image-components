import '@css/lightbox.css'

const TAP_TOLERANCE = 5
const SWIPE_DISTANCE = 45
const MAX_ZOOM = 4

function clamp(value, min, max) {
    return Math.max(min, Math.min(max, value))
}

function distance(first, second) {
    return Math.hypot(first.clientX - second.clientX, first.clientY - second.clientY)
}

export default class extends window.Controller
{
    static targets = ['dialog', 'link', 'image', 'zoom', 'counter', 'title']

    pointers = new Map()

    open(event) {
        if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
            return
        }

        if (!this.hasDialogTarget || !this.dialogTarget.showModal) {
            return
        }

        event.preventDefault()
        this.links = this.linkTargets
        this.zoomable = this.element.dataset.zoomable !== 'false'
        this.draggable = this.element.dataset.draggable !== 'false'
        this.zoomTarget.hidden = !this.zoomable
        this.dialogTarget.showModal()
        this.show(this.links.indexOf(event.currentTarget))
    }

    close() {
        if (this.dialogTarget.open) {
            this.dialogTarget.close()
        }
    }

    reset() {
        if (this.dialogTarget.open) {
            return
        }

        this.cancel()
        this.links = []
        this.imageTarget.removeAttribute('src')
    }

    disconnect() {
        if (!this.hasDialogTarget) {
            return
        }

        this.close()
        this.reset()
    }

    beforeSlide(event) {
        // Keep the carousel on the thumbnail that will regain focus.
        if (this.dialogTarget.open) {
            event.preventDefault()
        }
    }

    resize() {
        if (this.dialogTarget.open && this.scale > 1) {
            this.transform(this.scale, this.x, this.y)
        }
    }

    show(index) {
        const count = this.links.length
        this.index = (index + count) % count
        const link = this.links[this.index]
        const thumbnail = link.querySelector('img')

        this.cancel()
        this.transform(1, 0, 0)
        this.imageTarget.alt = thumbnail.alt
        this.imageTarget.src = link.href
        this.titleTarget.textContent = thumbnail.title
        this.counterTarget.textContent = count > 1 ? `${this.index + 1} / ${count}` : ''
    }

    previous() {
        if (this.links.length > 1) {
            this.show(this.index - 1)
        }
    }

    next() {
        if (this.links.length > 1) {
            this.show(this.index + 1)
        }
    }

    keydown(event) {
        if (event.key === 'Escape') {
            event.stopPropagation()
            return
        }

        if (event.altKey || event.metaKey || event.ctrlKey) {
            return
        }

        switch (event.key) {
            case 'ArrowLeft':
                this.previous()
                break
            case 'ArrowRight':
                this.next()
                break
            case '+':
                this.zoom(this.scale + 0.5)
                break
            case '-':
                this.zoom(this.scale - 0.5)
                break
            default:
                return
        }

        event.preventDefault()
        event.stopPropagation()
    }

    toggleZoom(event) {
        const point = event.target === this.imageTarget ? event : undefined
        this.zoom(this.scale > 1 ? 1 : 2, point)
    }

    wheel(event) {
        if (!this.zoomable) {
            return
        }

        event.preventDefault()
        this.zoom(this.scale - Math.sign(event.deltaY) * 0.25, event)
    }

    zoom(scale, point) {
        if (!this.zoomable) {
            return
        }

        scale = clamp(scale, 1, MAX_ZOOM)
        const ratio = scale / this.scale

        // Keep the pixel under the cursor or the pinch midpoint in place.
        const x = point ? point.clientX - this.dialogTarget.clientWidth / 2 : 0
        const y = point ? point.clientY - this.dialogTarget.clientHeight / 2 : 0
        this.transform(scale, x + (this.x - x) * ratio, y + (this.y - y) * ratio)
    }

    transform(scale, x, y) {
        const image = this.imageTarget
        const dialog = this.dialogTarget
        const maxX = Math.max(0, (image.offsetWidth * scale - dialog.clientWidth) / 2)
        const maxY = Math.max(0, (image.offsetHeight * scale - dialog.clientHeight) / 2)

        this.scale = scale
        this.x = clamp(x, -maxX, maxX)
        this.y = clamp(y, -maxY, maxY)
        image.style.transform = `translate(${this.x}px, ${this.y}px) scale(${scale})`
        this.zoomTarget.setAttribute('aria-pressed', scale > 1)
    }

    start(event) {
        if (event.button !== 0 || event.target.closest('button') || this.pointers.size >= 2) {
            return
        }

        event.target.setPointerCapture(event.pointerId)
        this.pointers.set(event.pointerId, event)
        this.moved = this.pointers.size > 1
        this.origin = this.moved ? null : event
    }

    move(event) {
        const previous = this.pointers.get(event.pointerId)
        if (!previous) {
            return
        }

        this.pointers.set(event.pointerId, event)
        if (this.pointers.size === 2) {
            this.pinch(event, previous)
            return
        }

        if (!this.moved && distance(event, this.origin) < TAP_TOLERANCE) {
            return
        }

        this.moved = true
        if (this.draggable && this.scale > 1) {
            const dx = event.clientX - previous.clientX
            const dy = event.clientY - previous.clientY
            this.transform(this.scale, this.x + dx, this.y + dy)
        }
    }

    pinch(event, previous) {
        const [first, second] = this.pointers.values()
        const other = first === event ? second : first
        const ratio = distance(event, other) / Math.max(1, distance(previous, other))

        this.zoom(this.scale * ratio, {
            clientX: (first.clientX + second.clientX) / 2,
            clientY: (first.clientY + second.clientY) / 2,
        })
    }

    end(event) {
        if (!this.pointers.delete(event.pointerId) || !this.origin) {
            return
        }

        const dx = event.clientX - this.origin.clientX
        const dy = event.clientY - this.origin.clientY
        this.origin = null

        // A tap after a swipe does not always generate a click on touch screens.
        if (!this.moved && Math.hypot(dx, dy) < TAP_TOLERANCE) {
            if (event.target === this.dialogTarget) {
                this.close()
            } else if (event.target === this.imageTarget) {
                this.toggleZoom(event)
            }
            return
        }

        if (!this.draggable || this.scale > 1 || Math.abs(dx) < SWIPE_DISTANCE || Math.abs(dx) <= Math.abs(dy)) {
            return
        }

        if (dx < 0) {
            this.next()
        } else {
            this.previous()
        }
    }

    cancel() {
        this.pointers.clear()
        this.origin = null
    }
}
