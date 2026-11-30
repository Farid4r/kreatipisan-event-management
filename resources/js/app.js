
import './bootstrap';

import Alpine from 'alpinejs';
import {
    createIcons,
    Bell,
    BriefcaseBusiness,
    CalendarDays,
    Camera,
    ChartNoAxesCombined,
    ClipboardList,
    Images,
    LayoutDashboard,
    ListChecks,
    LogOut,
    Menu,
    Settings,
    Users,
    Wallet,
} from 'lucide';

window.Alpine = Alpine;

Alpine.start();

createIcons({
    icons: {
        Bell,
        BriefcaseBusiness,
        CalendarDays,
        Camera,
        ChartNoAxesCombined,
        ClipboardList,
        Images,
        LayoutDashboard,
        ListChecks,
        LogOut,
        Menu,
        Settings,
        Users,
        Wallet,
    },
});
