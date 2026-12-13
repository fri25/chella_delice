/**
 * Estimation du prix en direct sur la fiche produit.
 * Le serveur (PriceCalculator) recalcule toujours le prix réel : ceci n'est qu'un affichage.
 *
 * @param {{base: number, variants: Record<string, number>, options: Record<string, number>}} pricing
 */
export default (pricing) => ({
    variantId: Object.keys(pricing.variants)[0] ?? null,
    single: {},   // { [groupId]: optionId } — groupes à choix unique
    multiple: [], // [optionId] — groupes à choix multiple
    quantity: 1,

    get unitPrice() {
        const base = this.variantId ? pricing.variants[this.variantId] : pricing.base;
        const selected = [...Object.values(this.single), ...this.multiple];
        const extras = selected.reduce((sum, id) => sum + (pricing.options[id] ?? 0), 0);

        return base + extras;
    },

    get total() {
        return this.unitPrice * Math.max(1, this.quantity);
    },

    format(amount) {
        return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
    },
});
