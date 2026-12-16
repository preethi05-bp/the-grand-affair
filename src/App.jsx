import { BrowserRouter, Route, Routes } from 'react-router-dom';
import Navbar from './components/Navbar';
import Footer from './components/Footer';
import ScrollToTop from './components/ScrollToTop';
import HomePage from './pages/HomePage';
import AboutPage from './pages/AboutPage';
import EventsPage from './pages/EventsPage';
import ThemesPage from './pages/ThemesPage';
import ExperiencePage from './pages/ExperiencePage';
import PackagesPage from './pages/PackagesPage';
import ContactPage from './pages/ContactPage';
import Chatbot from './components/Chatbot';
import VoiceConcierge from './components/VoiceConcierge';

export default function App() {
  return (
    <BrowserRouter>
      <ScrollToTop />
      <div className="app-shell">
        <Navbar />
        <main>
          <Routes>
            <Route path="/" element={<HomePage />} />
            <Route path="/about" element={<AboutPage />} />
            <Route path="/events" element={<EventsPage />} />
            <Route path="/themes" element={<ThemesPage />} />
            <Route path="/experience" element={<ExperiencePage />} />
            <Route path="/packages" element={<PackagesPage />} />
            <Route path="/contact" element={<ContactPage />} />
            <Route path="*" element={<HomePage />} />
          </Routes>
        </main>
        <Footer />
      </div>
      <Chatbot />
      <VoiceConcierge />
    </BrowserRouter>
  );
}


