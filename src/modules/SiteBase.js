class SiteBase {
    constructor() {
        this.header = document.querySelector('#header');
        this.body = document.querySelector('#body');

        this._bodyAddPaddingTop();
        this._frontHeaderSetting();
        this._floatCtaSetting();
    }

    _bodyAddPaddingTop(){
        window.addEventListener('load', (event) => {
            this.body.style.paddingTop = this.header.clientHeight + 'px';
        });
    }

    _frontHeaderSetting(){
        window.addEventListener('DOMContentLoaded', function(){
            let body = document.querySelector('body');
            let siteHeader = document.querySelector('.site-header');
            // フロントページのみ
            if( body.classList.contains('home') == true ){
                window.addEventListener('scroll', function(){
                    if(window.scrollY >= 50){
                        siteHeader.style.backgroundColor = "#fff";
                    }
                    if(window.scrollY < 50){
                        siteHeader.style.backgroundColor = "transparent";
                    }
                });
            } else {
                window.addEventListener('scroll', function(){
                    if(window.scrollY >= 50){
                        siteHeader.classList.add('is-scroll')
                    }
                    if(window.scrollY < 50){
                        siteHeader.classList.remove('is-scroll')
                    }
                });
            }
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