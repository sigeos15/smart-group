class Panel{
    constructor(){
        this.tabs = document.querySelectorAll('.js-tab');
        this.panels = document.querySelectorAll('.js-panel');
        this.title = document.querySelector('.js-page-title');
        this.event();
    }

    event(){
        this.tabs.forEach(el => {
            el.addEventListener("click", () => { this.tabSwitch(el) });
        });
    }

    tabSwitch(el){
        // タブのclassの値を変更
        document.querySelectorAll('.is-active')[0].classList.remove('is-active');
        el.classList.add('is-active');
        document.querySelectorAll('.is-show')[0].classList.remove('is-show');
        // コンテンツのclassの値を変更
        const arrayTabs = Array.prototype.slice.call(this.tabs);
        const panelIndex = arrayTabs.indexOf(el);
        this.panels[panelIndex].classList.add('is-show');
        this.title.innerHTML = this.switchTitle(panelIndex);
    }

    switchTitle(index) {
        switch (index) {
            case 0:
                return 'ご挨拶';
            case 1:
                return '会社概要';
            case 2:
                return '福利厚生';
            case 3:
                return '社内イベント';
            case 4:
                return 'アクセス';
            default:
                return 'ご挨拶';
        }
    }
}

export default Panel
