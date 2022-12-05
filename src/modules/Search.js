import axios from "axios";

class Search {
    //1.describe and create_initiate our object
    constructor() {
        this.addSearchHTML(); //必要なHTMLを挿入する
        this.resultsDiv       = document.querySelector("#search-overlay__results");
        this.openButton       = document.querySelectorAll(".js-search-trigger");
        this.closeButton      = document.querySelector(".search-overlay__close");
        this.searchOverlay    = document.querySelector(".search-overlay");
        this.searchField      = document.querySelector("#search-term");
        this.isOverlayOpen    = false;
        this.isSpinnerVisible = false;
        this.previousValue;
        this.typingTimer;
        this._events();
    }

    //2. events
    _events() {
        this.openButton.forEach(el => {
            el.addEventListener("click", e => {
                // イベントに対するデフォルトの動作をキャンセルする
                //これで　aやlinkの動作をキャンセル
                e.preventDefault();
                this.openOverlay();
            })
        });

        this.closeButton.addEventListener("click", () => this.closeOverlay());

        //keyの入力を監視してショートカットキーで検索を開けるようにする
        document.addEventListener("keydown", e => this.keyPressDispatcher(e));

        //検索キーワードが入力されたときに発火
        this.searchField.addEventListener("keyup", () => this.typingLogic());
    }


    //3. methods(function, action...)

    //footerの下に検索コンテンツを入れる
    addSearchHTML(){
        document.body.insertAdjacentHTML(
            "beforeend",
            `
                <!-- リアルタイム検索 -->
                <div class="search-overlay ">
                <div class="search-overlay__top">
                    <div class="container">
                    <i class="fa fa-search search-overlay__icon" aria-hedden="true"></i>
                    <input type="text" class="search-term" id="search-term" placeholder="What are you looking for? ">
                    <i class="fa fa-window-close search-overlay__close" aria-hedden="true"></i>
                </div>
                </div>
            
                <div class="container">
                    <div id="search-overlay__results"></div>
                </div>
                </div>
            `
        );
    }

    openOverlay() {
        this.searchOverlay.classList.add("search-overlay--active");
        document.body.classList.add("body-no-scroll");
        this.searchField.value = ""; // 検索を開いたときに前に検索したものを初期化する
        //すぐにfoucusさせるとうまく当たらないのでタイムラグを置いてfoucusさせる
        setTimeout(() => this.searchField.focus(), 301);
        console.log("our open method just ran!");
        this.isOverlayOpen = true;
        return false;
    }

    closeOverlay() {
        this.searchOverlay.classList.remove("search-overlay--active");
        document.body.classList.remove("body-no-scroll");
        console.log("our close method just ran!");
        this.isOverlayOpen = false;
    }

    keyPressDispatcher(e) {
        // console.log(e.keyCode);
        /**
         * keycode 83は「s」となる
         */
        if (
            e.keyCode == 83
            &&
            !this.isOverlayOpen
            &&
            document.activeElement.tagName != "INPUT"
            &&
            document.activeElement.tagName != "TEXTAREA"
        ) {
          this.openOverlay();
        }

        /**
         * ketcode27は[esc]を押したとき
         */
        if (e.keyCode == 27 && this.isOverlayOpen) {
          this.closeOverlay();
        }
    }

    typingLogic() {
        //検索ワードが変わらない時は発火させない
        if (this.searchField.value != this.previousValue) {
            //クリアすることでキーが入力されるたびにタイマーが発火する
            clearTimeout(this.typingTimer);

            //検索ワードがあるときに検索をかける
            if (this.searchField.value) {
              if (!this.isSpinnerVisible) {
                //loading icon
                this.resultsDiv.innerHTML = '<div class="spinner-loader"></div>';
                this.isSpinnerVisible = true;
              }
              this.typingTimer = setTimeout(this.getResults.bind(this), 750);
            } else {
                this.resultsDiv.innerHTML = "";
              this.isSpinnerVisible = false;
            }
        }
      
        //前回の検索キーワードを保持させる
        this.previousValue = this.searchField.value;
    }

    async getResults() {
        //コールバックをアロー関数にすることでthisの値が変わらない

        // universityDataはfunctions.phpで設定した変数

        //テンプレートリテラルを使うことで複数ぎょうでかける
        //テンプレートリテラルの中で配列を回すのにmapを使う
        // mapはJSの新しいバージョンの配列
        //テンプレートリテラルの中の条件分岐では三項演算子(Ternary Operator)が使える

        //posts以外にもpagesも検索できるようにする
        //同期と非同期を組み合わせる

        try {
            const response = await axios.get(universityData.root_url + "/wp-json/university/v1/search?term=" + this.searchField.value);
            const results = response.data;
            this.resultsDiv.innerHTML = `
              <div class="row">
                <div class="one-third">
                  <h2 class="search-overlay__section-title">General Information</h2>
                    ${results.generalInfo.length ? '<ul class="link-list min-list">' : "<p>No general information matches that search.</p>"}
                    ${results.generalInfo.map(item => `<li><a href="${item.permalink}">${item.title}</a> ${item.postType == "post" ? `by ${item.authorName}` : ""}</li>`).join("")}
                    ${results.generalInfo.length ? "</ul>" : ""}
                </div>
                <div class="one-third">
                  <h2 class="search-overlay__section-title">Programs</h2>
                    ${results.programs.length ? '<ul class="link-list min-list">' : `<p>No programs match that search. <a href="${universityData.root_url}/programs">View all programs</a></p>`}
                    ${results.programs.map(item => `<li><a href="${item.permalink}">${item.title}</a></li>`).join("")}
                    ${results.programs.length ? "</ul>" : ""}
      
                  <h2 class="search-overlay__section-title">Professors</h2>
                    ${results.professors.length ? '<ul class="professor-cards">' : `<p>No professors match that search.</p>`}
                    ${results.professors
                        .map(
                        item => `
                            <li class="professor-card__list-item">
                                <a class="professor-card" href="${item.permalink}">
                                <img class="professor-card__image" src="${item.image}">
                                <span class="professor-card__name">${item.title}</span>
                                </a>
                            </li>
                            `
                        ).join("")
                    }
                    ${results.professors.length ? "</ul>" : ""}
      
                </div>
                <div class="one-third">
                  <h2 class="search-overlay__section-title">Campuses</h2>
                    ${results.campuses.length ? '<ul class="link-list min-list">' : `<p>No campuses match that search. <a href="${universityData.root_url}/campuses">View all campuses</a></p>`}
                    ${results.campuses.map(item => `<li><a href="${item.permalink}">${item.title}</a></li>`).join("")}
                    ${results.campuses.length ? "</ul>" : ""}
      
                  <h2 class="search-overlay__section-title">Events</h2>
                    ${results.events.length ? "" : `<p>No events match that search. <a href="${universityData.root_url}/events">View all events</a></p>`}
                    ${results.events
                        .map(
                        item => `
                            <div class="event-summary">
                                <a class="event-summary__date t-center" href="${item.permalink}">
                                <span class="event-summary__month">${item.month}</span>
                                <span class="event-summary__day">${item.day}</span>  
                                </a>
                                <div class="event-summary__content">
                                <h5 class="event-summary__title headline headline--tiny"><a href="${item.permalink}">${item.title}</a></h5>
                                <p>${item.description} <a href="${item.permalink}" class="nu gray">Learn more</a></p>
                                </div>
                            </div>
                            `
                        ).join("")
                    }
                </div>
              </div>
            `;
            this.isSpinnerVisible = false;
        } catch (e) {
            console.error(e);
        }
    }

}

export default Search;