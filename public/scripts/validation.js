function getCommonWordsSet(str1, str2) {
    const words1 = new Set(str1.toLowerCase().split(/\W+/));
    const words2 = str2.toLowerCase().split(/\W+/);

    const common = new Set();
    for (const w of words2) {
        if (words1.has(w) && w.length > 0) {
            common.add(w);
        }
    }
    return common;
}

let quickCheckWords = new Set();
let quickCheckPassed = false;

 function validatelogemail() {
        const emailinput = document.getElementById("login-email");
        const emailerrormsg = document.getElementById("log-email-errorMsg");

        const emailregx = /^[a-zA-Z0-9._-]{3,64}@[a-zA-Z0-9.-]{1,264}\.[a-zA-Z]{2,}$/;

        const emailvalue = emailinput.value;

        if (emailregx.test(emailvalue)) {
            emailerrormsg.style.display = "none";
            return true;
        } else {
            emailerrormsg.style.display = "block";
            return false;
        }
    }

    const loginForm = document.getElementById("login-form");
    if (loginForm) {
        loginForm.addEventListener("submit", function(event){
            if (!validatelogemail()) {
                event.preventDefault();
            }
        });
    }


function validatesignup(event) {
    event.preventDefault(); 

    let isvalid = true;

 
    // username
    const usernameInput = document.getElementById("username");
    const usernameError = document.getElementById("username-error");

    const username = usernameInput.value;


    const badCharRegex = /[^a-zA-Z0-9._-]/;

    if (
        username.length < 3 ||
        username.length > 20 ||
        username.search(/[a-zA-Z]/) === -1 ||  // must contain a letter
        username.search(badCharRegex) !== -1 
    ) {
        usernameError.style.display = "block";
        isvalid = false;
    } else {
        usernameError.style.display = "none";
    }
    

    // email
    const signemailinput = document.getElementById("signup-email");
    const emailerrormsg = document.getElementById("sign-log-errorMsg");

    const emailregx = /^[a-zA-Z0-9._-]{3,64}@[a-zA-Z0-9.-]{1,264}\.[a-zA-Z]{2,}$/;
    signemailinput.value = signemailinput.value.replace(/\s+/g, ""); //clear the spaces

    const emailvalue = signemailinput.value;

    if (emailvalue.match(emailregx)) {  
        emailerrormsg.style.display = "none";
    } else {
        emailerrormsg.style.display = "block";
        isvalid = false; 
    }

    // pass
    const signpassinput = document.getElementById("signup-pass");
    const passerrormsg = document.getElementById("signup-pass-errorMsg");
    const regxpass = /^[a-zA-Z0-9._]{3,20}$/;

    if (signpassinput.value.match(regxpass)) {  
        passerrormsg.style.display = "none";
    } else {
        passerrormsg.style.display = "block";
        isvalid = false;
    }

    if (isvalid && !quickCheckPassed) {
        showQuickCheck();
        return;
    }

    if (isvalid && quickCheckPassed) {
    alert("Registration successful!");
    document.getElementById("signup-form").submit();
    }
}

//quick-check
let quickCheckShown = false;

function showQuickCheck() {

    if (quickCheckShown) return;
    quickCheckShown = true;

    const phrase1 = document.getElementById("quick-check1").textContent;
    const phrase2 = document.getElementById("quick-check2").textContent;

    // Extract common words into a Set
    quickCheckWords = getCommonWordsSet(phrase1, phrase2);

    const requiredPhrase = [...quickCheckWords].join(" "); //set → array → string

    // Show elements
    document.getElementById("quick-check1").style.display = "block";
    document.getElementById("quick-check2").style.display = "block";
    document.getElementById("quick-check3").style.display = "block";
    document.getElementById("quick-check-caption").style.display = "block";

    const quickInput = document.getElementById("quick-check3");

    quickInput.addEventListener("input", () => {
        const val = quickInput.value.trim().toLowerCase();

        if (val === requiredPhrase) {
            quickInput.style.border = "2px solid green";
            quickCheckPassed = true;
        } else {
            quickInput.style.border = "2px solid red";
            quickCheckPassed = false;
        }
    });
}


