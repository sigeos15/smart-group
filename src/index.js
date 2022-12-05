/* 3rd party packages */
import "sanitize.css";
import "../css/style.scss";
import "@glidejs/glide/dist/css/glide.core.min.css"

// Our modules / classes
import SiteBase from "./modules/SiteBase";
import MobileMenu from "./modules/MobileMenu";
import HeroSlider from "./modules/HeroSlider";
import Accordion from "./modules/Accordion";
import ToTopScroll from "./modules/ToTopScroll";
import Tab from "./modules/Tab";
import Panel from "./modules/Panel";


// Instantiate a new object using our modules/classes
const siteBase = new SiteBase();
const mobileMenu = new MobileMenu();

// const frontHeroSlider = new HeroSlider('front-hero-slider',{
//   type: "carousel",
//   autoplay: 3000,
//   focusAt: 'center',
//   perView: 4.3,
//   gap: 0,
//   breakpoints: {
//     1400: {
//       perView: 3.5,
//     },
//     1000: {
//       perView: 2.2
//     },
//     800: {
//       perView: 1.8
//     },
//     600: {
//       perView: 1.108,
//     }
//   }
// }, 'front-hero-slider__bullets');



new Accordion();
new ToTopScroll();
new Tab();
new Panel();


