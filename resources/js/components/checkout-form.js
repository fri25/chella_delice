/**
 * Formulaire de commande : frais de zone, total et acompte estimés, dates et créneaux indisponibles.
 * Le serveur revérifie tout (OrderService::prepare) au récapitulatif et à la validation.
 */
export default (config) => ({
    fulfillment: config.fulfillment,
    zoneId: config.zoneId ? String(config.zoneId) : '',
    date: config.date ?? '',
    time: config.time ?? '',
    paymentMode: config.paymentMode,

    get deliveryFee() {
        return this.fulfillment === 'delivery' && this.zoneId ? (config.zones[this.zoneId] ?? 0) : 0;
    },

    get total() {
        return config.subtotal + this.deliveryFee;
    },

    get deposit() {
        return Math.min(this.total, Math.ceil((this.total * config.depositRate) / 100 / 100) * 100);
    },

    get dateUnavailable() {
        return this.date !== '' && config.unavailable.includes(this.date);
    },

    isSlotTooEarly(slot) {
        return this.date !== '' && `${this.date}T${slot}` < config.earliest;
    },

    init() {
        // Si la date change et que l'heure choisie devient impossible, on la réinitialise.
        this.$watch('date', () => {
            if (this.time && this.isSlotTooEarly(this.time)) {
                this.time = '';
            }
        });
    },

    format(amount) {
        return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
    },
});
