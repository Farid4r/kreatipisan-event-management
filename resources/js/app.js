
import './bootstrap';

import Alpine from 'alpinejs';
import {
    createIcons,
    ArrowLeft,
    ArrowRight,
    Bell,
    BriefcaseBusiness,
    CalendarCheck,
    CalendarDays,
    CalendarPlus,
    CalendarRange,
    Camera,
    ChartNoAxesCombined,
    ChevronLeft,
    ChevronRight,
    ClipboardList,
    ContactRound,
    Images,
    Inbox,
    LayoutDashboard,
    ListChecks,
    LogOut,
    Menu,
    Plus,
    Settings,
    Sparkles,
    Users,
    UsersRound,
    Wallet,
    X,
} from 'lucide';

window.Alpine = Alpine;

Alpine.start();

createIcons({
    icons: {
        ArrowLeft,
        ArrowRight,
        Bell,
        BriefcaseBusiness,
        CalendarCheck,
        CalendarDays,
        CalendarPlus,
        CalendarRange,
        Camera,
        ChartNoAxesCombined,
        ChevronLeft,
        ChevronRight,
        ClipboardList,
        ContactRound,
        Images,
        Inbox,
        LayoutDashboard,
        ListChecks,
        LogOut,
        Menu,
        Plus,
        Settings,
        Sparkles,
        Users,
        UsersRound,
        Wallet,
        X,
    },
});
