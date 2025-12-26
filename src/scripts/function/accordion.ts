interface options {
  accordionTrigger: string;
  accordionTarget: string;
  responsive: {
    bool: boolean;
    switchSize: number;
    onAccordion?: {
      pc: boolean;
      sp: boolean;
    };
  };
  addBodyClass?: string | null;
  btnBottomFixed?: boolean;
  open?: {
    bool: boolean;
    openItem: number[];
  };
  multipleClickPrevention?: boolean;
  addFunc?: (state: 'open' | 'close', addFuncObj?: { target?: HTMLAreaElement; trigger?: HTMLAreaElement }) => void | null;
}
export function accordion(obj) {
  class Accordion {
    responsive: { bool: boolean; switchSize: number; onAccordion?: { pc: boolean; sp: boolean } };
    btnBottomFixed: boolean;
    bodyAddClass: HTMLElement;
    addBodyClass: string;
    addAutoTarget: HTMLElement;
    clickFlag: boolean;
    multipleClickPrevention: boolean;
    addFunc: (state: 'open' | 'close', addFuncObj?: { target?: HTMLAreaElement; trigger?: HTMLAreaElement }) => void;

    /**
     * アコーディオン
     * @constructorf
     * @param { Object } obj - 設定データ
     * @param { String } obj.accordionTrigger - アコーディオンを開くトリガー
     * @param { Arrey | string } obj.accordionTarget - 開く対象（jsのプロパティをいれる）
     * @param { function } obj.addFunc - レスポンシブ用のデータ
     * @param { Object } obj.responsive - レスポンシブ用のデータ
     * @param { boolean } obj.btnBottomFixed - ボタンを下付きにするかどうか
     * @param { boolean } obj.multipleClickPrevention 多重クリックを防止するかどうか。デフォルトでは true。
     */
    constructor(obj: options) {
      const triggerEls = document.querySelectorAll(obj.accordionTrigger);
      const targetName = obj.accordionTarget;
      this.responsive = obj.responsive;
      this.addFunc = obj.addFunc;
      this.btnBottomFixed = obj.btnBottomFixed;
      this.clickFlag = true;
      if (obj.multipleClickPrevention === undefined || !obj.multipleClickPrevention) {
        this.multipleClickPrevention = false;
      } else {
        this.multipleClickPrevention = true;
      }
      if (obj.addBodyClass) {
        this.addBodyClass = obj.addBodyClass;
        this.bodyAddClass = document.querySelector('body');
      }
      if (triggerEls !== null) {
        this.init(triggerEls, targetName);
      } else {
        return;
      }
    }

    /**
     * 関数の準備
     * @param {NodeList} triggerEls
     * @param {Arrey | string} targetName
     */
    init(triggerEls, targetName) {
      Array.prototype.forEach.call(triggerEls, (triggerEl) => {
        triggerEl.addEventListener(
          'click',
          (event) => {
            this.onPreventDefault(event);
            if (this.clickFlag) {
              this.clickFlag = !this.multipleClickPrevention;
              const target = this.determineType(targetName, triggerEl);
              const openTargetHeight = target.getBoundingClientRect().height;
              if (openTargetHeight !== 0) {
                target.style.height = openTargetHeight + 'px';
              }
              setTimeout(() => {
                if (this.responsive.bool) {
                  this.responsiveOnAccordion(target, triggerEl, this);
                } else {
                  this.open(target, triggerEl, this);
                }
              }, 0);
            } else {
              return;
            }
          },
          false
        );
      });
    }

    /**
     * preventDefault を行うタイミング
     */
    onPreventDefault(event) {
      if (this.responsive.bool) {
        if (window.matchMedia(`(max-width: ${this.responsive.switchSize - 1}px)`).matches) {
          if (this.responsive.onAccordion.sp) {
            event.preventDefault ? event.preventDefault() : (event.returnValue = false);
          } else {
            return false;
          }
        } else if (window.matchMedia(`(min-width:${this.responsive.switchSize}px)`).matches) {
          if (this.responsive.onAccordion.pc) {
            event.preventDefault ? event.preventDefault() : (event.returnValue = false);
          } else {
            return false;
          }
        }
      } else {
        event.preventDefault ? event.preventDefault() : (event.returnValue = false);
      }
    }

    /**
     * 開閉部分への指定が配列か文字列か判定
     */
    determineType(targetName, target) {
      if (Array.isArray(targetName)) {
        targetName.forEach((name) => {
          target = target[name];
        });
      } else {
        target = document.querySelector(targetName);
      }
      return target;
    }

    /**
     * サイズによっての挙動の変化
     * @param {HTMLElement} target
     * @param {HTMLElement} trigger
     * @param {this} self
     */
    responsiveOnAccordion(target, trigger, self) {
      if (window.matchMedia(`(max-width: ${self.responsive.switchSize - 1}px)`).matches) {
        if (self.responsive.onAccordion.sp) {
          self.open(target, trigger, self);
        } else {
          return false;
        }
      } else if (window.matchMedia(`(min-width:${self.responsive.switchSize}px)`).matches) {
        if (self.responsive.onAccordion.pc) {
          self.open(target, trigger, self);
        } else {
          return false;
        }
      }
    }

    /**
     * 開閉
     * @param {HTMLElement} target
     * @param {HTMLElement} trigger
     * @param {this} self
     */
    open(target, trigger, self) {
      if (trigger.classList.contains('is-open')) {
        target.style.height = 0;
        if (this.multipleClickPrevention) {
          // アニメーション が終わったら is-openがなどが消える。各々の指示は switchFlag 関数内にある
          target.addEventListener('transitionend', { handleEvent: this.switchFlag, target: target, trigger: trigger, self: self, close: true }, false);
        } else {
          trigger.classList.remove('is-open');
          if (self.addFunc) {
            self.addFunc('close', { target: target, trigger: trigger });
          }
          if (self.btnBottomFixed) {
            self.onBtnBottomFixed(trigger, target);
          }
          if (self.addBodyClass) {
            self.bodyAddClass.classList.remove(self.addBodyClass);
          }
        }
      } else {
        const height = this.getHeight(target);
        target.style.height = height + 'px';
        target.addEventListener('transitionend', this.addHeightAuto, false);
        trigger.classList.add('is-open');
        if (self.addFunc) {
          self.addFunc('open', { target: target, trigger: trigger });
        }
        if (self.addBodyClass) {
          self.bodyAddClass.classList.add(self.addBodyClass);
        }
        if (this.multipleClickPrevention) {
          target.addEventListener('transitionend', { handleEvent: this.switchFlag, target: target, trigger: trigger, self: self, close: false }, false);
        }
      }
    }

    /**
     * 高さの取得
     */
    getHeight(target) {
      return Array.prototype.reduce.call(
        target.children,
        (acc, value) => {
          const style = window.getComputedStyle(value);
          const marginTop = style.getPropertyValue('margin-top');
          const marginBottom = style.getPropertyValue('margin-bottom');
          const height = value.getBoundingClientRect().height;
          return height + parseFloat(marginBottom) + parseFloat(marginTop) + acc;
        },
        0
      );
    }

    /**
     * 高さ（auto）の取得
     *
     */
    addHeightAuto = (event) => {
      if (window.getComputedStyle(event.target).getPropertyValue('height') !== '0px') {
        event.target.style.height = 'auto';
      }
      event.target.removeEventListener('transitionend', this.addHeightAuto, false);
    };

    /**
     * 連続押し
     * 防止のflagの変換
     *
     */
    switchFlag = function (event) {
      this.self.clickFlag = true;
      if (this.close) {
        this.trigger.classList.remove('is-open');
        if (this.self.addFunc) {
          this.self.addFunc('close', { target: this.target, trigger: this.trigger });
        }
        if (this.self.btnBottomFixed) {
          this.self.onBtnBottomFixed(this.trigger, this.target);
        }
        if (this.self.addBodyClass) {
          this.self.bodyAddClass.classList.remove(this.self.addBodyClass);
        }
      }
      event.target.removeEventListener('transitionend', this, false);
    };

    /**
     * ボタンを下部に固定するか
     * @param {HTMLElement} target
     * @param {string} text
     */
    onBtnBottomFixed(trigger, target) {
      let scrollTop;
      const currentScrollTop = document.documentElement.scrollTop || document.body.scrollTop;
      let rect = trigger.getBoundingClientRect();
      const posTop = rect.top + currentScrollTop;
      let currentPosTop = posTop;
      let accordionReverseLoopAnime;
      let headPostionAnime;
      const pageBody = document.querySelectorAll('html,body');
      accordionReverseLoop();

      function accordionReverseLoop() {
        rect = trigger.getBoundingClientRect();
        scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
        currentPosTop = rect.top + scrollTop;
        Array.prototype.forEach.call(pageBody, function (value) {
          headPositonFixed(value); //jquery animeteで行なっていた部分
        });
        accordionReverseLoopAnime = window.requestAnimationFrame(accordionReverseLoop);
      }

      function headPositonFixed(trigger) {
        headPostion();
        function headPostion() {
          trigger.scrollTo(0, currentScrollTop - (posTop - currentPosTop));
        }
        headPostionAnime = window.requestAnimationFrame(headPostion);
      }

      target.addEventListener('transitionend', animeEnd, false);
      function animeEnd() {
        window.cancelAnimationFrame(accordionReverseLoopAnime);
        window.cancelAnimationFrame(headPostionAnime);
        target.removeEventListener('transitionend', animeEnd, false);
      }
    }
  }
  new Accordion(obj);
}
