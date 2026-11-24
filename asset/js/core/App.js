import Lazysrc from '@parallelogram-js/core/components/Lazysrc';

class App {
    constructor() {
        this.init();
    }

    init() {
        this.lazysrc = new Lazysrc({});
        this.lazysrc.update(document);
    }
}

export default App;
