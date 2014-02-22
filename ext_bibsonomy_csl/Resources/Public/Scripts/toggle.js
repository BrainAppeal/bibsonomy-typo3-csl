
function toggle(area, id) {

    var show = area + '-' + id; // element to show
    var hide = (area === 'bib') ? 'abs' + '-' + id : 'bib' + '-' + id; //element to hide

    if (document.getElementById(show)) {

        // hide the other one
        if (document.getElementById(hide)) {
            document.getElementById(hide).style.display = "none";
        }

        if (document.getElementById(show).style.display === 'none') {
            document.getElementById(show).style.display = 'block';
        }
        else {
            document.getElementById(show).style.display = 'none';
        }
    }
}