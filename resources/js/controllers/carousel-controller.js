export default class extends window.Controller
{
    connect() {
        this.carousel = window.Bootstrap.Carousel.getOrCreateInstance(this.element.querySelector('.oi-carousel'), {
            // @see https://getbootstrap.com/docs/5.0/components/carousel/#options
        })
    }

    disconnect() {
        this.carousel.pause()
        this.carousel.dispose()
    }
}
