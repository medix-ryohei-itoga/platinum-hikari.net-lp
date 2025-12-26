import { useMq } from "../common/mediaquery";

export function headerScripts() {
  class Header {
    target: HTMLElement;
    body: HTMLElement;
    dropDownTriggers: NodeListOf<Element>;
    globalMenu: HTMLElement;

    constructor() {
      this.body = document.querySelector('body');
      this.target = document.querySelector('.js-header');
      if(!this.target) return;
      this.globalMenu = this.target.querySelector('.js-global-nav');
      this.dropDownTriggers = this.target.querySelectorAll('.js-dropdown');
      this.init();
    }

    init() {
      this.intersectionHeaderLine(this.target);
      this.humburgerMenu();
      this.dropDownMenu();
      // this.currentMenu();
    }

    intersectionHeaderLine(target: HTMLElement) {
      if(!target) return;
      const targetLine = document.querySelector('.o-header_line');

      const options = {
        root: null,
        rootMargin: "0px",
        threshold: 0
      };

      const callback = (entries: IntersectionObserverEntry[]) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            this.body.classList.remove('is-scrolled');
          } else {
            this.body.classList.add('is-scrolled');
          }
        });
      };

      const observer = new IntersectionObserver(callback, options);

      observer.observe(targetLine);
    }

    dropDownMenu() {
      this.dropDownTriggers.forEach((trigger) => {
        trigger.addEventListener('mouseenter', () => {
          const target = trigger.querySelector('.o-global-menu_trigger');
          const panel = trigger.querySelector('.o-global-menu_panel');

          target.classList.add('is-active');
          panel.classList.add('is-active');
        });
        
        trigger.addEventListener('mouseleave', () => {
          const target = trigger.querySelector('.o-global-menu_trigger');
          const panel = trigger.querySelector('.o-global-menu_panel');

          target.classList.remove('is-active');
          panel.classList.remove('is-active');
        });
      });
    }

    humburgerMenu() {
      const menuTriggers = this.target.querySelectorAll('.js-menu-trigger');
      let menuFlag = false;

      menuTriggers.forEach((menuTrigger) => {
        menuTrigger.addEventListener('click', () => {
          useMq({
            type: 'max',
            query: '749px',
            onMatch: () => {
              if (menuFlag) {
                this.body.classList.remove('is-hamburger-sp-open');
                menuFlag = false;
              } else {
                this.body.classList.add('is-hamburger-sp-open');
                menuFlag = true;
              }
            },
            onUnmatch: () => {
              if (menuFlag) {
                this.body.classList.remove('is-hamburger-pc-open');
                menuFlag = false;
              } else {
                this.body.classList.add('is-hamburger-pc-open');
                menuFlag = true;
              }
            }
          })
        });
      });


      useMq({
        type: 'max',
        query: '749px',
        onMatch: () => {
          if (this.body.classList.contains('is-hamburger-pc-open')) {
            menuFlag = true;
            this.body.classList.remove('is-hamburger-pc-open');
            this.body.classList.add('is-hamburger-sp-open');
          }
        },
        onUnmatch: () => {
          if (this.body.classList.contains('is-hamburger-sp-open')) {
            menuFlag = true;
            this.body.classList.remove('is-hamburger-sp-open');
            this.body.classList.add('is-hamburger-pc-open');
          }
        }
      })
    }

    // currentMenu() {
    //   // urlのパスの一つ目を取得
    //   const path = location.pathname.split('/')[1];
    //   console.log(path);
    //   // メニューのリストのaタグからhrefを取得
    //   const menuList = this.globalMenu.querySelectorAll('a');
    //   // メニューのリストのaタグのhrefにpathの文字列が含まれていたらis-currentを付与
    //   menuList.forEach((menu) => {
    //     if (menu.getAttribute('href').indexOf(path) !== -1) {
    //       menu.classList.add('is-current');
    //     }
    //   });
    // }
  }

  new Header();
}