class MobileMenu {
  constructor() {
    this.menu = document.querySelector(".js-hum")
    this.links = document.querySelectorAll(".js-header-link")
    this.events()
  }

  events() {
    this.menu.addEventListener("click", () => this.openMenu());
    this.links.forEach(e => {
      e.addEventListener("click", () => this.openMenu())
    })
  }

  openMenu() {
    if(window.innerWidth < 960){
      this.menu.classList.toggle("is-active");
    }
    window.addEventListener("resize", () => {
      if(window.innerWidth >= 960){
        this.menu.classList.remove("is-active");
      }
    });
  }
}

export default MobileMenu
