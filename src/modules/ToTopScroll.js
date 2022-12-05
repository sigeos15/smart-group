class ToTopScroll{
    constructor() {
        this.topBtn = document.querySelectorAll('.js-top-button');
        this.event();
    }

    event(){
        this.topBtn.forEach(el => {
            el.addEventListener("click", () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    }
}
export default ToTopScroll