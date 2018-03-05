function toggleTrace() {
    if (document.getElementById('academicpuma_bibsonomyerror').style.display === 'block') {
        document.getElementById('academicpuma_bibsonomyerror').style.display = 'none';
    } else {
        document.getElementById('academicpuma_bibsonomyerror').style.display = 'block';
    }
}

function bindEvent(element, type, handler) {
    if (element.addEventListener) {
        element.addEventListener(type, handler, false);
    } else {
        element.attachEvent('on' + type, handler);
    }
}

function loadurl(dest, objnev) {

    try {
        xmlhttp = window.XMLHttpRequest ? new XMLHttpRequest() : new ActiveXObject("Microsoft.XMLHTTP");
    } catch (e) {
        console.log(e);
    }
    xmlhttp.onreadystatechange = function () {
        triggered(objnev);
    };

    xmlhttp.open("GET", dest);
    xmlhttp.send(null);
}

function triggered(objnev) {

    if ((xmlhttp.readyState == 4) && (xmlhttp.status == 200)) {
        document.getElementById(objnev).innerHTML = xmlhttp.responseText;
    }
}

function readAuthorLinksContainer() {
    if (document.getElementById('tx-extbibsonomy-csl-author-links-data')) {
        var textContent = document.getElementById('tx-extbibsonomy-csl-author-links-data').textContent.trim();
        var authorsJson = JSON.parse(textContent);
        var csl = '';
        if (document.getElementById('tx-extbibsonomy-csl-author-links-csl')) {
                csl = document.getElementById('tx-extbibsonomy-csl-author-links-csl').textContent.trim()
        }
        generateAuthorLinks(csl, authorsJson);
    }
}

function readTextFile(url) {
    // read text from URL location
    var request = new XMLHttpRequest();
    request.open('GET', url, true);
    request.setRequestHeader('Content-Type', 'text/plain');
    request.send();

    request.onreadystatechange = function () {
        if (request.readyState === 4 && request.status === 200) {
            var type = request.getResponseHeader('Content-Type');
            if (type.indexOf("text") !== 1) {
                var authorList = request.responseText.trim().split('\n');
                generateAuthorLinks(authorList);
            }
        }
    }

}

function generateAuthorLinks(csl, authorsJson) {

    var publications = document.getElementsByClassName('csl-entry');
    for (var i = 0; i < publications.length; i++) {
        var authorsWithLinks = '';
        // Check, if CSL used a author span
        if (publications[i].getElementsByClassName('citeproc-author').length > 0) {
            var authors = publications[i].getElementsByClassName('citeproc-author')[0].innerHTML.split(';');
            // Iterate through authors in publication
            for (var j = 0; j < authors.length; j++) {
                var lastname = authors[j].substring(0, authors[j].indexOf(',')).trim();
                var obj = getByLastname(authorsJson.authors, lastname);
                if (obj !== undefined && obj.url != 'none') {
                    authorsWithLinks += '<a target="_blank" href="' + obj.url +
                        '">' + authors[j] + '</a>';
                } else {
                    authorsWithLinks += authors[j];
                }
                authorsWithLinks += '; ';
            }
            publications[i].getElementsByClassName('citeproc-author')[0].innerHTML =
                authorsWithLinks.substring(0, authorsWithLinks.length - 2);
        } else if (csl === 'Springer LNCS') {
            var authors = publications[i].innerHTML.substring(0, publications[i].innerHTML.indexOf(':')).split('., ');
            var tmp = publications[i].innerHTML.substring(publications[i].innerHTML.indexOf(':'));

            for (var j = 0; j < authors.length; j++) {
                if (authors.length > 1 && j < authors.length - 1) {
                    authors[j] = authors[j] + '.';
                }
                var lastname = authors[j].substring(0, authors[j].indexOf(',')).trim();
                var obj = getByLastname(authorsJson.authors, lastname);
                if (obj !== undefined && obj.url != 'none') {
                    authorsWithLinks += '<a target="_blank" href="' + obj.url +
                        '">' + authors[j] + '</a>';
                } else {
                    authorsWithLinks += authors[j];
                }
                authorsWithLinks += ', ';
            }
            publications[i].innerHTML = authorsWithLinks.substring(0, authorsWithLinks.length - 2) + tmp;
        } else {
            // Not a supported CSL used
            break;
        }
    }
}

function getByLastname(arr, lastname) {

    for (var i = 0; i < arr.length; i++) {
        if (arr[i].lastname === lastname) return arr[i];
    }
}

function validateAuthorLinkEntry(entry) {
    var entryArr = entry.split(';');
    if (entryArr.length != 3) return false;
    var regExNames = new RegExp(/([A-Z])\w+, ([A-Z])\w+/);
    if (!regExNames.test(entryArr[0])) return false;
    var regExUrl = new RegExp(/(https?:\/\/(www\.)?[-a-zA-Z0-9@:%._\+~#=]{2,256}\.[a-z]{2,6}\b([-a-zA-Z0-9@:%_\+.~#?&//=]*)|none)/);
    if (!regExUrl.test(entryArr[1])) return false;
    // Not complex regular expression for email-validation, since we allow users to enter e-mails with any given escape at-character
    var regExMail = new RegExp(/([\w\(\)\[\].-]+|none)/);
    if (!regExMail.test(entryArr[1])) return false;
    return true;
}

function escapeBibtex() {
    var items = document.getElementsByClassName('tx-extbibsonomycsl-pub-bibtex-content');
    for (var i = 0; i < items.length; i++) {
        var item = items[i];
        item.value = item.value.replace(/%/g, '\\%');
        item.value = item.value.replace(/~/g, '\\~');
        item.value = item.value.replace(/&/g, '\\&');
        item.value = item.value.replace(/#/g, '\\#');
        item.value = item.value.replace(/_/g, '\\_');
        // Remove backslashes of double escaped characters, till a better regex is found
        item.value = item.value.replace(/\\\\/g, '\\');
    }
}

function linkDisplay() {
    var items = document.getElementsByClassName('tx-extbibsonomycsl-bib-link');

    for (i = 0; i < items.length; i++) {

        var item = items[i];

        item.addEventListener('click', function (event) {

            event = event || window.event;

            if (this.className.indexOf('bibtex') > -1 ||
                this.className.indexOf('endnote') > -1 ||
                this.className.indexOf('abstract') > -1) {

                event.preventDefault();
            }

            // get href
            var href = this.childNodes[1].getAttribute("href");

            //get area (abs|bib)
            var area = this.childNodes[1].getAttribute("rel").substr(0, 3);

            //get id
            var id = this.childNodes[1].getAttribute("rel").substr(4);

            // toggle
            var show = area + '-' + id; // element id to show

            var hide = new Array();

            //hide bibtex or abstract?
            if (area === 'bib') {
                hide[0] = 'abs' + '-' + id;
                hide[1] = 'end' + '-' + id;
            } else if (area === 'abs') {
                hide[0] = 'bib' + '-' + id;
                hide[1] = 'end' + '-' + id;
            } else if (area === 'end') {
                hide[0] = 'abs' + '-' + id;
                hide[1] = 'bib' + '-' + id;
            }

            //element to show
            var showVar = document.getElementById(show);

            if (showVar) {

                // hide the other one
                if (document.getElementById(hide[0])) {
                    document.getElementById(hide[0]).style.display = "none";
                }
                if (document.getElementById(hide[1])) {
                    document.getElementById(hide[1]).style.display = "none";
                }

                if (showVar.style.display === 'none') {
                    showVar.style.display = 'block';
                } else {
                    showVar.style.display = 'none';
                }
            }
            // if this container for link to bibtex
//            if (this.className.indexOf('bibtex') > -1 || this.className.indexOf('endnote') > -1) {
//
//                loadurl(href, area + "-" + id);
//            }

            return false;
        });
    }
}

window.addEventListener("load", function () {

    console.log("am i alive?");
    readAuthorLinksContainer();
    linkDisplay();
    escapeBibtex();
});