import {
    ArrowRightLeft,
    FileText,
    Folder,
    Globe,
    Image,
    LayoutGrid,
    Lightbulb,
    Mail,
    MailCheck,
    Settings,
    Calculator,
    Users,
    BookOpen,
    Signpost,
    Swords,
} from '@lucide/vue';
import { dashboard } from '@/routes/admin';
import { index as categories } from '@/routes/admin/categories';
import { index as challenges } from '@/routes/admin/challenges';
import { index as ideas } from '@/routes/admin/ideas';
import { index as media } from '@/routes/admin/media';
import { index as messages } from '@/routes/admin/messages';
import { index as pages } from '@/routes/admin/pages';
import { index as posts } from '@/routes/admin/posts';
import { index as redirects } from '@/routes/admin/redirects';
import { index as subscribers } from '@/routes/admin/subscribers';
import { edit as settings } from '@/routes/admin/settings';
import { index as suggestions } from '@/routes/admin/suggestions';
import { index as tools } from '@/routes/admin/tools';
import { index as users } from '@/routes/admin/users';
import type { NavItem } from '@/types';

/** Menu du CMS ; les entrées réservées à l'administrateur sont masquées pour le rédacteur. */
export function adminNavItems(isAdmin: boolean): NavItem[] {
    const everyone: NavItem[] = [
        { title: 'Tableau de bord', href: dashboard(), icon: LayoutGrid },
        { title: 'Articles', href: posts(), icon: FileText },
        { title: "Idées d'articles", href: ideas(), icon: Lightbulb },
        { title: 'Médiathèque', href: media(), icon: Image },
    ];

    if (!isAdmin) {
        return everyone;
    }

    return [
        ...everyone,
        { title: 'Catégories', href: categories(), icon: Folder },
        { title: 'Outils', href: tools(), icon: Calculator },
        { title: 'Défis', href: challenges(), icon: Swords },
        { title: 'Suggestions', href: suggestions(), icon: Signpost },
        { title: 'Pages fixes', href: pages(), icon: BookOpen },
        { title: 'Comptes et auteurs', href: users(), icon: Users },
        { title: 'Redirections', href: redirects(), icon: ArrowRightLeft },
        { title: 'Abonnés', href: subscribers(), icon: MailCheck },
        { title: 'Messages', href: messages(), icon: Mail },
        { title: 'Réglages', href: settings(), icon: Settings },
    ];
}

export const siteNavItem: NavItem = {
    title: 'Voir le site',
    href: '/',
    icon: Globe,
};
