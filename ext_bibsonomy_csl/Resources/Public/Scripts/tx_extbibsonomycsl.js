
function bindEvent(element, type, handler) {
    if (element.addEventListener) {
        element.addEventListener(type, handler, false);
    } else {
        element.attachEvent('on' + type, handler);
    }
}

function loadurl(dest, objnev) {

    //document.getElementById(objnev).innerHTML = "Processing...";

    try {
        xmlhttp = window.XMLHttpRequest ? new XMLHttpRequest() : new ActiveXObject("Microsoft.XMLHTTP");
    } catch (e) {
        console.log(e);
    }
    xmlhttp.onreadystatechange = function() {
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


window.addEventListener("load", function() {
    var items = document.getElementsByClassName('tx-extbibsonomycsl-bib-link');

    for (i = 0; i < items.length; i++) {
        
        var item = items[i];
        
        item.addEventListener('click', function(event) {
            
            //event = event || window.event;
            
            if (this.className.indexOf('bibtex') > -1 || this.className.indexOf('abstract') > -1) {
                event.preventDefault();
            }

            // get href
            var href = this.childNodes[1].getAttribute("href");

            //get area (abs|bib)
            var area = this.childNodes[1].getAttribute("rel").substr(0, 3);

            //get id
            var id = this.childNodes[1].getAttribute("rel").substr(4);

            // toggle 
            var show = area + '-' + id; // element to show
            var hide = (area === 'bib') ? 'abs' + '-' + id : 'bib' + '-' + id; //element to hide
            
            var showVar = document.getElementById(show);
            console.log(showVar);
            
            if (showVar) {

                // hide the other one
                if (document.getElementById(hide)) {
                    document.getElementById(hide).style.display = "none";
                }

                if (showVar.style.display === 'none') {
                    console.log(showVar.style.display);
                    showVar.style.display = 'block';
                }
                else {
                    showVar.style.display = 'none';
                }
            } 

            // if this container for link to bibtex
            if (this.className.indexOf('bibtex') > -1) {

                loadurl(href, area+"-"+id);
            }

            return false;
        });
    }
});
