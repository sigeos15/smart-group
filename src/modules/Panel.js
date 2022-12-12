class Panel{
    constructor(){
        this.tabs = document.querySelectorAll('.js-tab');
        this.panels = document.querySelectorAll('.js-panel');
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
    }
}

export default Panel
