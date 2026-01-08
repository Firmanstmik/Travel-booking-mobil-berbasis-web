import React from 'react';
import { createRoot } from 'react-dom/client';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import BookingApp from './modules/BookingApp.jsx';

const queryClient = new QueryClient();

function mount() {
  const el = document.getElementById('customer-booking-root');
  if (!el) return;
  const root = createRoot(el);
  root.render(
    <React.StrictMode>
      <QueryClientProvider client={queryClient}>
        <BookingApp />
      </QueryClientProvider>
    </React.StrictMode>
  );
}

mount();

