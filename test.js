(function () {
    // Localize jQuery variable
    var jQuery;
    var useNoConflict = true;
    var mercuryURL = "https://mercury.connective.com.au";
    var mercuryCalculatorsURL = mercuryURL + "/calculators/";
    if (window.location.origin === "https://devcalculators.connective.com.au") {
        mercuryURL = window.location.origin;
        mercuryCalculatorsURL = window.location.origin + "/";
    }
    // Uncomment for local development only do not commit
    // mercuryCalculatorsURL = "./";

    /******** Load jQuery if not present *********/
    if (window.jQuery === undefined || window.jQuery.fn.jquery !== '1.11.3') {
        useNoConflict = false;
        var script_tag = document.createElement('script');
        script_tag.setAttribute("type", "text/javascript");
        script_tag.setAttribute("src", "https://code.jquery.com/jquery-2.2.4.min.js");
        if (script_tag.readyState) {
            script_tag.onreadystatechange = function () { // For old versions of IE
                if (this.readyState === 'complete' || this.readyState === 'loaded') {
                    scriptLoadHandler();
                }
            };
        } else { // Other browsers
            script_tag.onload = scriptLoadHandler;
        }
        // Try to find the head, otherwise default to the documentElement
        (document.getElementsByTagName("head")[0] || document.documentElement).appendChild(script_tag);
    } else {
        // The jQuery version on the window is the one we want to use
        jQuery = window.jQuery;
        main();
    }

    /******** Called once jQuery has loaded ******/
    function scriptLoadHandler() {
        // Restore $ and window.jQuery to their previous values and store the
        // new jQuery in our local jQuery variable
        jQuery = window.jQuery.noConflict(useNoConflict);
        // Call our main function
        main();
    }
    /******** Receive an post message from each iframe of body size ******/
    window.addEventListener('message', function (event) {
        if (event.origin === mercuryURL) {
            jQuery(document).ready(function ($) {
                var iFrame = event.data;
                if (iFrame && typeof iFrame === "string") {
                    var iFrameValue = iFrame.split("|");
                    // Resize the iframes when the window is resized
                    $(window).resize(function () {
                        $("#" + iFrameValue[0]).height(iFrameValue[1] + "px");
                    }).resize();
                    if (event.origin !== mercuryURL) return;
                }
            });
        }
    }, false);
    /******** Our main function ********/
    function main() {
        jQuery(document).ready(function ($) {
            var css_custom = $("<link>", {
                rel: "stylesheet",
                href: mercuryCalculatorsURL + "css/custom.min.css",
                type: "text/css"
            });
            var css_colorPicker = $("<link>", {
                rel: "stylesheet",
                href: mercuryCalculatorsURL + "css/colorpicker.min.css",
                type: "text/css"
            });
            css_custom.appendTo('head');
            css_colorPicker.appendTo('head');
            var applyColorsFn = function (responseObj) {
                var colors = responseObj.colors;
                if (!colors) {
                    return;
                }
                colors = colors.split('|');
                var m4Colors = false;
                if (colors[0].indexOf('#') === -1) {
                    m4Colors = true;
                    for (var i = 0; i < colors.length; i++) {
                        colors[i] = '#' + (parseInt(colors[i])).toString(16);
                        for (var j = colors[i].length; j < 7; j++) {
                            colors[i] = colors[i] + '0';
                        }
                    }
                }
                var headerColor = null;
                var bgColor = null;
                var labelColor = null;
                var resultsBgColor = null;
                if (m4Colors) {
                    headerColor = colors[0];
                    bgColor = colors[2];
                    labelColor = colors[3];
                    resultsBgColor = colors[4];
                } else {
                    headerColor = colors[0];
                    labelColor = colors[1];
                    resultsBgColor = colors[2];
                    bgColor = colors[3];
                }
                // Find all iframes
                var $iframes = $("iframe");
                var iframeCalculatorCount = 0;
                // Apply a custom stylesheet to all iframes individually, based on the colors retrieved from Mercury
                $iframes.each(function () {
                    var src = $(this).attr('src');
                    if (src) {
                        if (src.substring(0, mercuryURL.length) === mercuryURL && iframeCalculatorCount < 3) {
                            var iframe = $(this)[0];
                            var iframeDocument = $(this)[0].contentWindow;
                            var url = mercuryURL;
                            var i = 0;
                            iframe.onload = function () {
                                var setColors = setInterval(function () {
                                    var message = headerColor + "|" + labelColor + "|" + resultsBgColor + "|" + bgColor;
                                    iframeDocument.postMessage(message, url);
                                    if (i > 5) {
                                        window.clearInterval(setColors);
                                    } else {
                                        i++;
                                    }
                                }, 200);
                            }
                        }
                    }
                });
            }
            var cbFunction = function (responseObj) {
                if (responseObj.success === true) {
                    // Color Picker
                    if ($('#connective-color-picker-container').length > 0) {
                        $.getScript(mercuryCalculatorsURL + "js/jscolor.min.js", function () {
                            $('#connective-color-picker-container').html(
                                '<div class="connective-htmlcw-cp-container">' +
                                '<div class="connective-htmlcw-cp-inner">' +
                                '<div class="connective-htmlcw-cp-item">Main heading: ' +
                                '<input id="connective-htmlcw-cp-primary" value="#337AB7" onchange="connective_htmlcw_common_functions.updateColor(this)"' +
                                ' class="jscolor { position:\'top\', backgroundColor:\'#2d3639\'}">' +
                                '</div>' +
                                '<div class="connective-htmlcw-cp-item">Labels: ' +
                                '<input id="connective-htmlcw-cp-secondary" value="#5c5c5c" onchange="connective_htmlcw_common_functions.updateColor(this)"' +
                                ' class="jscolor { position:\'top\', backgroundColor:\'#2d3639\'}">' +
                                '</div>' +
                                '<div class="connective-htmlcw-cp-item">Results background: ' +
                                '<input id="connective-htmlcw-cp-results" value="#f2f2f2" onchange="connective_htmlcw_common_functions.updateColor(this)" ' +
                                'class="jscolor { position:\'top\', backgroundColor:\'#2d3639\'}">' +
                                '</div>' +
                                '<div class="connective-htmlcw-cp-item">Background: ' +
                                '<input id="connective-htmlcw-cp-background" value="fafafa" onchange="connective_htmlcw_common_functions.updateColor(this)" ' +
                                'class="jscolor { position:\'top\', backgroundColor:\'#2d3639\'}">' +
                                '</div>' +
                                '</div>' +
                                '<div>' +
                                '<button class="button" onclick="connective_htmlcw_common_functions.alertColors()">Get color codes</button>' +
                                '<input id="connective-htmlcw-cp-color-result" type="text" style="color: black;" ' +
                                'onClick="this.setSelectionRange(0, this.value.length)" readonly size="32"></input>' +
                                '</div>' +
                                '</div>'
                            );
                        });
                    }
                    // Property Fees
                    if ($('#connective-property-fees-calculator').length > 0) {
                        $('#connective-property-fees-calculator').html(
                            '<iframe id="propertyFeesIframe" class="mercuryCalculator" src="' + mercuryCalculatorsURL + 'property-fees-layout.html" width="100%" height="100%" frameborder=0 scrolling="no" style="min-height:535px"></iframe>'
                        );
                    }
                    // Borrowing Capacity
                    if ($('#connective-borrowing-capacity-calculator').length > 0) {
                        $('#connective-borrowing-capacity-calculator').html(
                            '<iframe id="borrowingCapacityIframe" class="mercuryCalculator" src="' + mercuryCalculatorsURL + 'how-much-can-i-borrow-layout.html" width="100%" height="100%" frameborder=0 scrolling="no" style="min-height:1019px"></iframe>'
                        );
                    }
                    // Repayments
                    if ($('#connective-repayments-calculator').length > 0) {
                        $('#connective-repayments-calculator').html(
                            '<iframe id="repaymentsIframe" class="mercuryCalculator" src="' + mercuryCalculatorsURL + 'extra-repayment-layout.html" width="100%" height="100%" frameborder=0 scrolling="no" style="min-height:713px"></iframe>'
                        );
                    }
                    applyColorsFn(responseObj);
                } else {

                    if ($('#connective-property-fees-calculator').length > 0) {
                        $('#connective-property-fees-calculator').html("<div>The calculators have not been configured correctly. " +
                            "Please contact the Connective Mercury Helpdesk.</div>");
                    }
                    if ($('#connective-borrowing-capacity-calculator').length > 0) {
                        $('#connective-borrowing-capacity-calculator').html("<div>The calculators have not been configured correctly. " +
                            "Please contact the Connective Mercury Helpdesk.</div>");
                    } else if ($('#connective-repayments-calculator').length > 0) {
                        $('#connective-repayments-calculator').html("<div>The calculators have not been configured correctly. " +
                            "Please contact the Connective Mercury Helpdesk.</div>");
                    }
                }
            }
            $.getScript(mercuryCalculatorsURL + "js/CommonFunctions.min.js", function () {
                $.getScript(mercuryCalculatorsURL + "js/bootstrap.min.js", function () {
                    connective_htmlcw_common_functions.authenticate(cbFunction);
                });
            });
        });
    }
})();