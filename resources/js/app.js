import './bootstrap'
import Alpine from 'alpinejs'

window.Alpine = Alpine

/* =========================
   MOBILE NAV (GLOBAL)
========================= */
window.mobileNav = function () {
    return {
        open: false,
        scrolled: false,

        startX: 0,
        currentX: 0,
        startTime: 0,
        dragging: false,

        init() {
            window.addEventListener('scroll', () => {
                this.scrolled = window.scrollY > 10
            })
        },

        toggle() {
            this.open ? this.close() : this.openMenu()
        },

        openMenu() {
            this.open = true
            document.body.classList.add('overflow-hidden')
        },

        close() {
            this.open = false
            document.body.classList.remove('overflow-hidden')
            this.resetSwipe()
        },

        /* ----- DRAG ANIMATION ----- */
        get drawerStyle() {
            if (!this.dragging) return ''
            const translate = Math.min(0, this.currentX - this.startX)
            return `transform: translateX(${translate}px)`
        },

        startSwipe(e) {
            this.startX = e.touches[0].clientX
            this.startTime = Date.now()
            this.dragging = true
        },

        moveSwipe(e) {
            if (!this.dragging) return
            this.currentX = e.touches[0].clientX
        },

        endSwipe() {
            if (!this.dragging) return

            const distance = this.startX - this.currentX
            const time = Date.now() - this.startTime
            const velocity = distance / time

            if (distance > 80 || velocity > 0.6) {
                this.close()
            }

            this.resetSwipe()
        },

        resetSwipe() {
            this.dragging = false
            this.startX = this.currentX = this.startTime = 0
        },

        /* ----- EDGE SWIPE TO OPEN ----- */
        edgeSwipeStart(e) {
            if (this.open) return
            this.startX = e.touches[0].clientX
            this.startTime = Date.now()
            this.dragging = true
        },

        edgeSwipeMove(e) {
            if (!this.dragging || this.open) return
            this.currentX = e.touches[0].clientX
        },

        edgeSwipeEnd() {
            if (!this.dragging) return

            const distance = this.currentX - this.startX
            const time = Date.now() - this.startTime
            const velocity = distance / time

            if (distance > 80 || velocity > 0.6) {
                this.openMenu()
            }

            this.resetSwipe()
        }
    }
}

Alpine.start()
