/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!******************************!*\
  !*** ./resources/js/home.js ***!
  \******************************/
//click event for hamburger menu
if (document.querySelector('.ham-button')) {
  document.querySelector('.ham-button').addEventListener('click', function (e) {
    e.preventDefault();
    document.querySelector('.nav').classList.add('open');
  });
} //close event for hamburger menu


if (document.querySelector('.nav-overlay')) {
  document.querySelector('.nav-overlay').addEventListener('click', function (e) {
    e.preventDefault();
    document.querySelector('.nav').classList.remove('open');
  });
} //open event for drop down menu for user logout


if (document.querySelector('.user-menu-button')) {
  document.querySelector('.user-menu-button').addEventListener('click', function (e) {
    e.preventDefault();
    document.querySelector('.user-menu').classList.toggle('hidden');
  });
} //click outside


document.addEventListener('click', function (e) {
  //user menu dropdown outside click event
  if (!document.querySelector('.user-menu-button').contains(e.target)) {
    document.querySelector('.user-menu').classList.add('hidden');
  }
});
/******/ })()
;