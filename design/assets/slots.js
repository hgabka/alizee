// Tries assets/photos/<slot>.(jpg|jpeg|webp|png) for every [data-slot]; the first one that loads replaces the illustration (the element's inline background-image).
(function () {
  var exts = ['jpg', 'jpeg', 'webp', 'png'];
  [].forEach.call(document.querySelectorAll('[data-slot]'), function (el) {
    var name = el.getAttribute('data-slot');
    (function tryExt(i) {
      if (i >= exts.length) return;
      var url = 'assets/photos/' + name + '.' + exts[i];
      var img = new Image();
      img.onload = function () { el.style.backgroundImage = 'url(' + url + ')'; el.classList.add('has-photo'); };
      img.onerror = function () { tryExt(i + 1); };
      img.src = url;
    })(0);
  });
})();
