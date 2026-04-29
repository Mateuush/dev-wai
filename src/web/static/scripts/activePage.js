"use strict";
const navLinks = document.querySelector('.navbar');
if (navLinks) {
    const links = Array.from(navLinks.getElementsByTagName('a'));
    const link = links.find((link) => link.href === document.location.href);
    if (link) {
        link.classList.toggle('active-tab-link');
    }
}
