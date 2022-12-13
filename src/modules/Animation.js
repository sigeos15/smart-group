class Animation {
    constructor() {
        this._loadAnimation();
        this._scrollAnimation();
    }

    _loadAnimation(){
        setTimeout(() => {
            let element = document.getElementsByClassName('load-fade');
            if(!element) return; // 要素がない場合は終了
            
            for(let i = 0; i < element.length; i++) { 
                element[i].classList.add('is-load-show');
            }
        }, 600);
    }

    _scrollAnimation(){
        window.addEventListener('scroll', () => {
            let element = document.getElementsByClassName('scroll-up');
            if(!element) return;
            let scrollY = window.pageYOffset;
            let windowH = window.innerHeight;
            let showTiming = 200; // 要素を表示するタイミング
            for(let i = 0; i < element.length; i++) { 
                let elemClientRect = element[i].getBoundingClientRect(); 
                let elemY = scrollY + elemClientRect.top; 
                if(scrollY > elemY - windowH + showTiming) {
                    element[i].classList.add('is-scroll-show');
                }
            }
        }); // スクロール時に実行
    }
}

export default Animation;