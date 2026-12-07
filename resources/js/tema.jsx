import { createRoot } from 'react-dom/client';
import ToggleTema from './komponen/ToggleTema.jsx';

// Tempat React dipasang: <div id="toggle-tema"> di layouts/app.blade.php
const wadah = document.getElementById('toggle-tema');

if (wadah) {
    createRoot(wadah).render(<ToggleTema />);
}