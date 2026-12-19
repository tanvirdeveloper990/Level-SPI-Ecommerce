export function promoSettings(settings) {
    return {
        promo_enabled: settings.promo_enabled ?? true,
        promo_label: settings.promo_label ?? settings.company_name,
        promo_title: settings.promo_title ?? 'Inside our showroom',
        promo_description: settings.promo_description ?? 'Step inside the Level Spl showroom and explore sneakers for the whole family, neatly tailored shirts and everyday bags. Pair a fresh set of sneakers with your favourite shirt, then finish the look with a watch or sunglasses.',
        promo_button: settings.promo_button ?? 'Shop Now',
        promo_link: settings.promo_link ?? '/products',
        promo_background: settings.promo_background ?? '#f4f4f5',
        promo_color: settings.promo_color ?? '#111111',
        promo_right: settings.promo_right ?? false,
    };
}
