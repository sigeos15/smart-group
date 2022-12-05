import Glide from "@glidejs/glide"

class HeroSlider {
  constructor(element, settings, dotElment) {
    this.el = element;
    this.settings = settings;
    this.dotElment = dotElment;
    this.event();
  }

  event(){
    if (document.querySelector(`.${this.el}`)) {

      //ドットある時
      if(document.querySelector(`.${this.dotElment}`)){
        // count how many slides there are
        const dotCount = document.querySelectorAll(`.${this.el}__slide`).length
  
        // Generate the HTML for the navigation dots
        let dotHTML = ""
        for (let i = 0; i < dotCount; i++) {
          dotHTML += `<button class="glide__bullet" data-glide-dir="=${i}"></button>`
        }
  
        // Add the dots HTML to the DOM
        document.querySelector(`.${this.dotElment}`).insertAdjacentHTML("beforeend", dotHTML)
      }

      // Actually initialize the glide / slider script
      let glide = new Glide(`.${this.el}`, this.settings)
      glide.mount()
    }
  }
}

export default HeroSlider
