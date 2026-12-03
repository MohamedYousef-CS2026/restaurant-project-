/* script.js - shared JavaScript for every page.
   Source: Lab 6-8 - plain JavaScript, var, prompt(), document.write(),
   if/else, alert(). No libraries, no frameworks. */
function showWelcome() {
    var name = prompt("Enter your name:", "");
    if (name != null && name != "") {
        alert("Welcome to Tasty Bites Restaurant, " + name);
    }
}
function showDateTime() {
    var d = new Date();
    alert("Today is " + d);
}
