export function SearchProductForm() {
  class SearchProductForm {
    formObj: Element;
    formObjs: Element;
    body: HTMLBodyElement;
    caseObj: Element;
    formCount: Element;
    formResult: Element;
    moreBtn: Element;
    resetBtns: Element;
    moreForm: Element;
    base_api_url: string;
    constructor() {
      this.body = document.querySelector('body');
      this.caseObj = this.body.querySelector("#js-search-case");
      this.formObj = this.body.querySelector("#js-search-modal");
      this.formObjs = this.body.querySelector(".js-search-modal");
      this.formResult = this.body.querySelector("#js-search-result");
      this.moreBtn = this.body.querySelector("#js-search-more");
      this.moreForm = this.body.querySelector("#js-page-form");
      this.resetBtns = this.body.querySelector(".js-form-reset");
      this.init();
      this.base_api_url = "/wp-json/aioi/v1/case/";
      console.log(this.formObjs);
    }
    init() {
      if(this.caseObj){
        if (this.formObj) {
          this.formObj.addEventListener('submit',(event) => {
            event.preventDefault();
            //送信されたformを取得
            const form = event.target as HTMLFormElement;
            this.submitData(form , 'submit');
          });
          const inputs = this.formObj.querySelectorAll('input[type="checkbox"]');
          Array.prototype.forEach.call(inputs, (input) => {
            input.addEventListener('change', (event) => {
              const form = this.formObj as HTMLFormElement;
              this.submitData(form , 'count');
            });
          });
        }
        //ロード時countがPER_PAGE_CASEより少なかったらmoreボタンを非表示
        const counts   = this.body.querySelectorAll('.js-search-count');
        const per_page = this.body.querySelector('#PER_PAGE_CASE') as HTMLInputElement;
        const per_page_value = Number(per_page.value);
        Array.prototype.forEach.call(counts, (count) => {
          if( Number(count.textContent) < per_page_value ){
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
            this.submitData(this.moreForm as HTMLFormElement , 'submit');
          });
        }

        if ( this.resetBtns ) {
          this.resetBtns.addEventListener('click', (event) => {
            event.preventDefault();
            const form = this.formObj as HTMLFormElement;
            //formのチェックボックスをすべて解除
            const inputs = form.querySelectorAll('input[type="checkbox"]');
            Array.prototype.forEach.call(inputs, (input) => {
              input.checked = false;
            });
            this.submitData(form , 'count');
          });
        }
      }
    }
    submitData( form: HTMLFormElement , mode = 'submit' ) {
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
          if( mode == 'submit' ){
            if( json.mode == 'append'){
              this.formResult.innerHTML = this.formResult.innerHTML + json.html;
            }else{
              this.formResult.innerHTML = json.html;
            }
            //formオブジェクトの上層にある.o-modalを取得
            const modal = form.closest('.o-modal');
            const close = modal.querySelector('.js-modal-visible__close');
            //closeボタンがある場合、closeeのclickイベントを発火
            if(close){
              close.dispatchEvent(new Event('click'));
            }
            const counts = this.body.querySelectorAll('.js-search-count');
            Array.prototype.forEach.call(counts, (count) => {
              count.textContent = json.count;
            });
            const industry = this.body.querySelector('#js-search-industry') as HTMLInputElement;
            industry.value = json.value.industry;
            const place = this.body.querySelector('#js-search-place') as HTMLInputElement;
            place.value = json.value.place;
            const procedure = this.body.querySelector('#js-search-procedure') as HTMLInputElement;
            procedure.value = json.value.procedure;
            const issue = this.body.querySelector('#js-search-issue') as HTMLInputElement;
            issue.value = json.value.issue;
            const product = this.body.querySelector('#js-search-product') as HTMLInputElement;
            product.value = json.value.product;
            //json.lastがtrueの場合、ボタンを非表示
            const more = this.body.querySelector('#js-search-more-wrap') as HTMLElement;
            if( json.last == true ){
              more.style.display = "none";
            }else{
              more.style.display = "block";
            }
            //json.urlがある場合、ブラウザのURLを書き換える
            if( json.url ){
              history.replaceState('','',json.url);
            }
            //json.titleがある場合、ブラウザのタイトルを書き換える
            if( json.title ){
              document.title = json.title;
            }
            if( json.h1 ){
              //.js_seo_titleがある場合、すべてテキストを書き換える
              const seo_title = document.querySelectorAll('.js_seo_title');
              Array.prototype.forEach.call(seo_title, (title) => {
                title.textContent = json.h1;
              });
            }
            if( json.bread ){
              //.js_seo_bread
              const bread_wrap = document.querySelectorAll('.o-breadcrumb_list')[0];
              const bread_list = bread_wrap.querySelectorAll('li');
              if( bread_list.length == 2 ){
                Array.prototype.forEach.call(bread_list, (li) => {
                  li.querySelector('a').classList.remove('js_seo_bread');
                });
                const li = document.createElement('li');
                li.classList.add('js_seo_bread');
                li.textContent = json.bread;
                bread_wrap.appendChild(li);
              }
              const seo_title = bread_wrap.querySelectorAll('.js_seo_bread');
              Array.prototype.forEach.call(seo_title, (title) => {
                title.textContent = json.bread;
              });
            }
            //json.keywordsがある場合、ブラウザのキーワードを書き換える
            if( json.keywords ){
              const meta = document.querySelector('meta[name="keywords"]') as HTMLMetaElement;
              meta.content = json.keywords;
            }
            //json.descriptionがある場合、ブラウザのディスクリプションを書き換える
            if( json.description ){
              const meta = document.querySelector('meta[name="description"]') as HTMLMetaElement;
              meta.content = json.description;
            }
          }else if( mode == 'count' ){
            const modal = form.closest('.o-modal');
            const counts = modal.querySelectorAll('.js-search-count');
            Array.prototype.forEach.call(counts, (count) => {
              count.textContent = json.count;
            });
          }
        })
        .catch(( error ) => {
          console.log();
        });
    }
  }
  new SearchProductForm();
}