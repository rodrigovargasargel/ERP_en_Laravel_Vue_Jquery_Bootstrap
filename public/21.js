(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[21],{

/***/ "./node_modules/vue-cal/dist/i18n/ka.es.js":
/*!*************************************************!*\
  !*** ./node_modules/vue-cal/dist/i18n/ka.es.js ***!
  \*************************************************/
/*! exports provided: allDay, createEvent, dateFormat, day, default, deleteEvent, month, months, noEvent, today, week, weekDays, year, years */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "allDay", function() { return M; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "createEvent", function() { return l; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "dateFormat", function() { return m; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "day", function() { return o; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "default", function() { return D; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "deleteEvent", function() { return Y; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "month", function() { return d; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "months", function() { return e; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "noEvent", function() { return r; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "today", function() { return y; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "week", function() { return n; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "weekDays", function() { return a; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "year", function() { return s; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "years", function() { return t; });
/**
  * vue-cal v3.11.0
  * (c) 2022 Antoni Andre <antoniandre.web@gmail.com>
  * @license MIT
  */
const a = ["\u10DD\u10E0\u10E8\u10D0\u10D1\u10D0\u10D7\u10D8", "\u10E1\u10D0\u10DB\u10E8\u10D0\u10D1\u10D0\u10D7\u10D8", "\u10DD\u10D7\u10EE\u10E8\u10D0\u10D1\u10D0\u10D7\u10D8", "\u10EE\u10E3\u10D7\u10E8\u10D0\u10D1\u10D0\u10D7\u10D8", "\u10DE\u10D0\u10E0\u10D0\u10E1\u10D9\u10D4\u10D5\u10D8", "\u10E8\u10D0\u10D1\u10D0\u10D7\u10D8", "\u10D9\u10D5\u10D8\u10E0\u10D0"], e = ["\u10D8\u10D0\u10DC\u10D5\u10D0\u10E0\u10D8", "\u10D7\u10D4\u10D1\u10D4\u10E0\u10D5\u10D0\u10DA\u10D8", "\u10DB\u10D0\u10E0\u10E2\u10D8", "\u10D0\u10DE\u10E0\u10D8\u10DA\u10D8", "\u10DB\u10D0\u10D8\u10E1\u10D8", "\u10D8\u10D5\u10DC\u10D8\u10E1\u10D8", "\u10D8\u10D5\u10DA\u10D8\u10E1\u10D8", "\u10D0\u10D2\u10D5\u10D8\u10E1\u10E2\u10DD", "\u10E1\u10D4\u10E5\u10E2\u10D4\u10DB\u10D1\u10D4\u10E0\u10D8", "\u10DD\u10E5\u10E2\u10DD\u10DB\u10D1\u10D4\u10E0\u10D8", "\u10DC\u10DD\u10D4\u10DB\u10D1\u10D4\u10E0\u10D8", "\u10D3\u10D4\u10D9\u10D4\u10DB\u10D1\u10D4\u10E0\u10D8"], t = "\u10EC\u10DA\u10D4\u10D1\u10D8", s = "\u10EC\u10D4\u10DA\u10D8", d = "\u10D7\u10D5\u10D4", n = "\u10D9\u10D5\u10D8\u10E0\u10D0", o = "\u10D3\u10E6\u10D4", y = "\u10D3\u10E6\u10D4\u10E1", r = "\u10E6\u10DD\u10DC\u10D8\u10E1\u10EB\u10D8\u10D4\u10D1\u10D0 \u10D0\u10E0 \u10D0\u10E0\u10D8\u10E1", M = "\u10DB\u10D7\u10D4\u10DA\u10D8 \u10D3\u10E6\u10D4", Y = "\u10EC\u10D0\u10E8\u10DA\u10D0", l = "\u10E8\u10D4\u10E5\u10DB\u10D4\u10DC\u10D8\u10D7 \u10E6\u10DD\u10DC\u10D8\u10E1\u10EB\u10D8\u10D4\u10D1\u10D0", m = "dddd D MMMM YYYY", D = { weekDays: a, months: e, years: "\u10EC\u10DA\u10D4\u10D1\u10D8", year: "\u10EC\u10D4\u10DA\u10D8", month: "\u10D7\u10D5\u10D4", week: "\u10D9\u10D5\u10D8\u10E0\u10D0", day: "\u10D3\u10E6\u10D4", today: "\u10D3\u10E6\u10D4\u10E1", noEvent: "\u10E6\u10DD\u10DC\u10D8\u10E1\u10EB\u10D8\u10D4\u10D1\u10D0 \u10D0\u10E0 \u10D0\u10E0\u10D8\u10E1", allDay: "\u10DB\u10D7\u10D4\u10DA\u10D8 \u10D3\u10E6\u10D4", deleteEvent: "\u10EC\u10D0\u10E8\u10DA\u10D0", createEvent: "\u10E8\u10D4\u10E5\u10DB\u10D4\u10DC\u10D8\u10D7 \u10E6\u10DD\u10DC\u10D8\u10E1\u10EB\u10D8\u10D4\u10D1\u10D0", dateFormat: "dddd D MMMM YYYY" };



/***/ })

}]);