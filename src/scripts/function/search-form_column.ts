export function SearchColumnForm() {
  class SearchColumnForm {
    columnObj: Element;
    formObj: Element;
    body: HTMLBodyElement;
    formCount: Element;
    formResult: Element;
    moreBtn: Element;
    moreForm: Element;
    base_api_url: string;
    constructor() {
      this.body = document.querySelector('body');
      this.columnObj = this.body.querySelector("#js-search-column");
      this.formResult = this.body.querySelector("#js-search-result");
      this.moreBtn = this.body.querySelector("#js-search-more");
      this.moreForm = this.body.querySelector("#js-page-form");
      this.init();
      this.base_api_url = "/wp-json/aioi/v1/column/";
    }
    init() {
      if (this.columnObj) {
        this.columnObj.addEventListener('submit',(event) => {
          event.preventDefault();
          //送信されたformを取得
          const form = event.target as HTMLFormElement;
          this.submitData(form);
        });
        //ロード時countがPER_PAGE_COLUMNより少なかったらmoreボタンを非表示
        const counts   = this.body.querySelectorAll('.js-search-count');
        const per_page = this.body.querySelector('#PER_PAGE_COLUMN') as HTMLInputElement;
        const per_page_value = Number(per_page.value);
        Array.prototype.forEach.call(counts, (count) => {
          if( Number(count.textContent) <= per_page_value ){
            const more = this.body.querySelector('#js-search-more-wrap') as HTMLElement;
            more.style.display = "none";
          }
        });
        if ( this.moreBtn ) {
          this.moreBtn.addEventListener('click', (event) => {
            event.preventDefault();
            //js-search-pagedをカウントアップ
            const paged = this.body.querySelector('#js-search-paged') as HTMLInputElement;
            paged.value = String(Number(paged.value) + 1);
            this.submitData(this.moreForm as HTMLFormElement);
          });
        }
      }
    }
    submitData( form: HTMLFormElement ) {
      //form内の値をすべて取得してGETパラメータに変換
      const formData = new FormData(form);
      const params = new URLSearchParams();
      formData.forEach((value, key) => {
        params.append(key, value );
      });
      //GETパラメータを取得
      const query = params.toString();
      //APIにパラメータを渡して値を取得
      const api_url = this.base_api_url + "?" + query;
      //api_urlからJSONを取得する
      fetch(api_url)
        .then((response) => {
          return response.json();
        })
        .then((json) => {
          if( json.mode == 'append'){
            this.formResult.innerHTML = this.formResult.innerHTML + json.html;
          }else{
            this.formResult.innerHTML = json.html;
          }
          const counts = this.body.querySelectorAll('.js-search-count');
          Array.prototype.forEach.call(counts, (count) => {
            count.textContent = json.count;
          });

          //json.lastがtrueの場合、ボタンを非表示
          const more = this.body.querySelector('#js-search-more-wrap') as HTMLElement;
          if( json.last == true ){
            more.style.display = "none";
          }else{
            more.style.display = "block";
          }

        })
        .catch(( error ) => {
          console.log();
        });
    }
  }
  new SearchColumnForm();
}