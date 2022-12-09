class ToTopScroll{
    constructor() {
        this.topBtn = document.querySelector('.js-top-button');
        this.event();
    }

    event(){
        window.addEventListener('DOMContentLoaded', () => {  
            this.topBtn.style.opacity = 0;          
            window.addEventListener('scroll', () => {
                if(window.scrollY >= 50){
                    this.topBtn.style.opacity = 1;  
                    // this.topBtn.classList.add('is-scroll');
                }
                if(window.scrollY < 50){
                    this.topBtn.style.opacity = 0;
                    // this.topBtn.classList.remove('is-scroll');
                }
            });
            this.topBtn.addEventListener("click", () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    }
}
export default ToTopScroll