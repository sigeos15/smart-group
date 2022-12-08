class MobileMenu {
  constructor() {
    this.menu = document.querySelector(".js-hum");
    this.img = document.querySelector(".js-hum-img");
    this.menuNav = document.querySelector(".js-hum-nav");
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
      this.menuNav.classList.toggle("is-active");
      this.img.classList.toggle("is-active");
    }
    window.addEventListener("resize", () => {
      if(window.innerWidth >= 960){
        this.menu.classList.remove("is-active");
        this.menuNav.classList.remove("is-active");
        this.img.classList.remove("is-active");
      }
    });
  }
}

export default MobileMenu
