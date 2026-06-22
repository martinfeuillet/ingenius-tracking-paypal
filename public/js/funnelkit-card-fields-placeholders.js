(function () {
    'use strict';

    var config = window.itpFunnelKitCardFields || {};
    var placeholders = config.placeholders || {};

    function getPlaceholder(key, fallback) {
        return placeholders[key] || fallback;
    }

    function mergePlaceholder(options, placeholder) {
        var merged = {};
        var key;

        options = options || {};

        for (key in options) {
            if (Object.prototype.hasOwnProperty.call(options, key)) {
                merged[key] = options[key];
            }
        }

        if (!merged.placeholder) {
            merged.placeholder = placeholder;
        }

        return merged;
    }

    function patchField(cardFields, fieldName, placeholder) {
        var originalField = cardFields[fieldName];

        if (typeof originalField !== 'function') {
            return;
        }

        cardFields[fieldName] = function (options) {
            return originalField.call(cardFields, mergePlaceholder(options, placeholder));
        };
    }

    function patchCardFields() {
        if (!window.paypal || typeof window.paypal.CardFields !== 'function' || window.paypal.__itpCardFieldsPatched) {
            return false;
        }

        var originalCardFields = window.paypal.CardFields;

        window.paypal.CardFields = function (cardFieldsConfig) {
            var cardFields = originalCardFields.call(this, cardFieldsConfig);

            if (!cardFields || cardFields.__itpPlaceholdersPatched) {
                return cardFields;
            }

            patchField(cardFields, 'NumberField', getPlaceholder('number', 'Numero de carte'));
            patchField(cardFields, 'ExpiryField', getPlaceholder('expiry', 'MM / AA'));
            patchField(cardFields, 'CVVField', getPlaceholder('cvv', 'CVV'));

            cardFields.__itpPlaceholdersPatched = true;

            return cardFields;
        };

        window.paypal.__itpCardFieldsPatched = true;

        return true;
    }

    if (patchCardFields()) {
        return;
    }

    var attempts = 0;
    var timer = window.setInterval(function () {
        attempts += 1;

        if (patchCardFields() || attempts >= 40) {
            window.clearInterval(timer);
        }
    }, 50);
}());
