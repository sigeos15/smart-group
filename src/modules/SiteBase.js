class SiteBase {
    constructor() {
        this.header = document.querySelector('#header');
        this.body = document.querySelector('#body');

        this._mouseHover();
        this._bodyAddPaddingTop();
        this._frontHeaderSetting();
        // this._floatCtaSetting();
    }

    _mouseHover(){
        window.addEventListener('DOMContentLoaded', () => {
            const pcNav = document.querySelectorAll('.js-pc-nav > li');
            const hoverLink = document.querySelector('.js-hover-target');
            const hoverActiveContents = document.querySelector('.header__pc-nav-hover');
            function close(){
                hoverActiveContents.style.height = '0px';
                hoverActiveContents.style.opacity = 0;
                hoverActiveContents.style.visibility = 'hidden';
            }
            hoverLink.addEventListener('mouseover', () => {
                hoverActiveContents.style.height = '60px';
                hoverActiveContents.style.opacity = 1;
                hoverActiveContents.style.visibility = 'visible';
                hoverActiveContents.style.backgroundColor = '#F7F7F7';
            });
            hoverActiveContents.addEventListener('mouseleave', () => {
                close();
            });
            pcNav.forEach(el => {
                if(el.classList.contains('js-hover-target') !== true){
                    el.addEventListener('mouseover', () => {
                        close();
                    });
                }
            });
        });
    }

    _bodyAddPaddingTop(){
        window.addEventListener('DOMContentLoaded', (event) => {
            this.body.style.paddingTop = this.header.clientHeight + 'px';
        });
    }

    _frontHeaderSetting(){
        window.addEventListener('DOMContentLoaded', () => {            
            window.addEventListener('scroll', () => {
                if(window.scrollY >= 50){
                    this.header.classList.add('is-scroll');
                }
                if(window.scrollY < 50){
                    this.header.classList.remove('is-scroll');
                }
            });
        });
    }

    _floatCtaSetting(){
        window.addEventListener('DOMContentLoaded', () => {
            const floatNav = document.querySelector('.flow-nav');
            floatNav.style.opacity = "0";
            floatNav.style.pointerEvent = "none";
            floatNav.style.transition = ".3s ease-out";
            if(floatNav){
                window.addEventListener('scroll', () => {
                    if(window.scrollY >= 50){
                        floatNav.style.opacity = "1";
                        floatNav.style.pointerEvent = "auto";
                    }
                    if(window.scrollY < 50){
                        floatNav.style.opacity = "0";
                        floatNav.style.pointerEvent = "none";
                    }
                });
                window.addEventListener('resize', () => {
                    floatNav.style.opacity = "0";
                    floatNav.style.pointerEvent = "none";
                });
            }
        });
    }
}

export default SiteBase;