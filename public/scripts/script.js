// paragraphs
const paragraphs = document.getElementsByTagName("p");
console.log("Paragraphs count:", paragraphs.length);

// headers
const h2s = document.getElementsByTagName("h2");
console.log("h2s count:", h2s.length);

// body color
const bodycolor = getComputedStyle(document.body).backgroundColor;
console.log("Bg's color:", bodycolor);

// h1 font size
const h1s = document.getElementsByTagName("h1");
if (h1s.length > 0) {
    const h1sfontsize = getComputedStyle(h1s[0]).fontSize;
    console.log("h1's font size value:", h1sfontsize);
} else {
    console.log("no h1s on this page");
}

// add event listener to all elements
const allelems = document.getElementsByTagName("*");

for (let i = 0; i < allelems.length; i++) {
    let element = allelems[i];
    let origcolor = getComputedStyle(element).backgroundColor;

    element.addEventListener("mouseenter", function () {
        element.style.backgroundColor = "red";
    });

    element.addEventListener("mouseleave", function () {
        element.style.backgroundColor = origcolor;
    });
}
