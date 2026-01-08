import React, { useMemo, useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import Calendar from 'react-calendar';
import 'react-calendar/dist/Calendar.css';
import axios from 'axios';
import jsPDF from 'jspdf';
import html2canvas from 'html2canvas';

const api = axios.create({ baseURL: '/api' });

function StatusPill({ available }) {
  return (
    <span className={`inline-block px-2 py-1 text-xs rounded ${available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}`}>
      {available ? 'Available' : 'Not Available'}
    </span>
  );
}

function CarCard({ car, onBook }) {
  return (
    <div className="border rounded-lg p-4 flex flex-col">
      <img src={car.image_url} alt={car.full_name} className="w-full h-40 object-cover rounded" />
      <div className="mt-3 flex-1">
        <div className="flex items-center justify-between">
          <h3 className="font-semibold">{car.full_name}</h3>
          <StatusPill available={car.available} />
        </div>
        <div className="text-sm text-gray-600 mt-1">{car.seats} seats • {car.transmission} • {car.fuel_type}</div>
        <div className="mt-2 text-blue-600 font-semibold">Rp {Number(car.price_per_hour).toLocaleString('id-ID')}/jam</div>
        <div className="text-xs text-gray-500 mt-1">Tersedia: {car.available_units} dari {car.total_units}</div>
      </div>
      <button disabled={!car.available} onClick={() => onBook(car)} className={`mt-3 btn ${car.available ? 'btn-primary' : 'btn-disabled'}`}>
        Book Now
      </button>
    </div>
  );
}

function CarsGrid({ onSelectCar }) {
  const { data, isLoading, isError } = useQuery({ queryKey: ['cars'], queryFn: async () => (await api.get('/cars')).data.data, refetchInterval: 30000 });
  if (isLoading) return <div>Loading cars...</div>;
  if (isError) return <div>Failed to load cars.</div>;
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      {data.map((car) => (
        <CarCard key={car.id} car={car} onBook={onSelectCar} />
      ))}
    </div>
  );
}

function Receipt({ booking }) {
  return (
    <div id="receipt" className="p-4 max-w-md bg-white">
      <h2 className="text-xl font-bold mb-2">Booking Receipt</h2>
      <div className="text-sm">Booking ID: {booking.id}</div>
      <div className="text-sm mb-2">Date: {new Date(booking.created_at).toLocaleString()}</div>
      <img src={booking.car?.image_url} alt={booking.car?.full_name} className="w-full h-40 object-cover rounded" />
      <div className="mt-2 font-semibold">{booking.car?.full_name}</div>
      <div className="text-sm">Customer: {booking.customer_name}</div>
      <div className="text-sm">Pickup: {booking.pickup_location}</div>
      <div className="text-sm">Destination: {booking.destination_location}</div>
      <div className="text-sm">Pickup Date: {booking.pickup_date} {booking.pickup_time}</div>
      <div className="text-sm">Payment: {booking.payment_method}</div>
      <div className="text-sm font-semibold mt-2">Total: Rp {Number(booking.total_price).toLocaleString('id-ID')}</div>
    </div>
  );
}

function SuccessView({ booking, onBack }) {
  const adminPhone = booking.car?.whatsapp_number || '6281234567890';
  const msg = encodeURIComponent(`Hello Admin, I’ve just booked ${booking.car?.full_name} for ${booking.pickup_date}. Please confirm my reservation. Thank you 🙏`);

  const handleDownload = async () => {
    const element = document.getElementById('receipt');
    const canvas = await html2canvas(element);
    const imgData = canvas.toDataURL('image/png');
    const pdf = new jsPDF('p', 'mm', 'a4');
    const width = pdf.internal.pageSize.getWidth();
    const height = (canvas.height * width) / canvas.width;
    pdf.addImage(imgData, 'PNG', 0, 0, width, height);
    pdf.save(`booking_${booking.id}.pdf`);
  };

  return (
    <div className="space-y-4">
      <div className="p-3 bg-green-50 border border-green-200 rounded">Booking confirmed!</div>
      <Receipt booking={booking} />
      <div className="flex gap-2">
        <button className="btn btn-primary" onClick={handleDownload}>Download Receipt</button>
        <button className="btn btn-outline" onClick={() => window.open(`https://wa.me/${adminPhone}?text=${msg}`,'_blank')}>WhatsApp Admin</button>
        <button className="btn" onClick={onBack}>Back to cars</button>
      </div>
    </div>
  );
}

function BookingForm({ car, onSuccess, onCancel }) {
  const [date, setDate] = useState(new Date());
  const [form, setForm] = useState({
    customer_name: '',
    customer_phone: '',
    customer_email: '',
    pickup_location: '',
    destination_location: '',
    pickup_time: '09:00',
    duration_hours: 24,
    notes: '',
    payment_method: 'transfer',
  });

  const { data: availability } = useQuery({
    queryKey: ['availability', car.id, date.getMonth(), date.getFullYear()],
    queryFn: async () => (await api.get(`/cars/${car.id}/availability`, { params: {
      start: new Date(date.getFullYear(), date.getMonth(), 1).toISOString().slice(0,10),
      end: new Date(date.getFullYear(), date.getMonth()+1, 0).toISOString().slice(0,10),
    }})).data,
    enabled: !!car,
    refetchInterval: 30000,
  });

  const unavailable = new Set(availability?.unavailable_dates || []);

  const queryClient = useQueryClient();
  const mutation = useMutation({
    mutationFn: async (payload) => (await api.post('/bookings', payload)).data.data,
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['cars'] }),
  });

  const tileDisabled = ({ date: d, view }) => {
    if (view !== 'month') return false;
    const ymd = d.toISOString().slice(0,10);
    return unavailable.has(ymd);
  };

  const submit = async (e) => {
    e.preventDefault();
    const payload = {
      car_id: car.id,
      customer_name: form.customer_name,
      customer_phone: form.customer_phone,
      customer_email: form.customer_email || null,
      pickup_location: form.pickup_location,
      destination_location: form.destination_location,
      pickup_date: date.toISOString().slice(0,10),
      pickup_time: form.pickup_time,
      duration_hours: Number(form.duration_hours),
      payment_method: form.payment_method,
      notes: form.notes || null,
    };
    const res = await mutation.mutateAsync(payload);
    onSuccess(res);
  };

  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <img src={car.image_url} alt={car.full_name} className="w-full h-56 object-cover rounded" />
        <h2 className="text-xl font-semibold mt-2">{car.full_name}</h2>
        <div className="text-sm text-gray-600">{car.seats} seats • {car.transmission} • {car.fuel_type}</div>
        <div className="mt-2">Packages:
          <ul className="list-disc ml-5 text-sm">
            {Object.entries(car.available_pricing || {}).map(([key, v]) => (
              <li key={key}>{v.label}: {v.formatted_price}</li>
            ))}
          </ul>
        </div>
      </div>
      <div>
        <form className="space-y-3" onSubmit={submit}>
          <Calendar value={date} onChange={setDate} tileDisabled={tileDisabled} />
          <div className="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
              <label className="label">Name</label>
              <input className="input" required value={form.customer_name} onChange={e=>setForm({...form, customer_name:e.target.value})} />
            </div>
            <div>
              <label className="label">Phone</label>
              <input className="input" required value={form.customer_phone} onChange={e=>setForm({...form, customer_phone:e.target.value})} />
            </div>
            <div>
              <label className="label">Email</label>
              <input className="input" type="email" value={form.customer_email} onChange={e=>setForm({...form, customer_email:e.target.value})} />
            </div>
            <div>
              <label className="label">Pickup Time</label>
              <input className="input" type="time" required value={form.pickup_time} onChange={e=>setForm({...form, pickup_time:e.target.value})} />
            </div>
            <div>
              <label className="label">Duration (hours)</label>
              <input className="input" type="number" min={1} max={720} required value={form.duration_hours} onChange={e=>setForm({...form, duration_hours:e.target.value})} />
            </div>
            <div>
              <label className="label">Payment Method</label>
              <select className="input" value={form.payment_method} onChange={e=>setForm({...form, payment_method:e.target.value})}>
                <option value="transfer">Bank Transfer</option>
                <option value="ewallet">E-Wallet</option>
                <option value="whatsapp">WhatsApp Admin</option>
              </select>
            </div>
            <div className="md:col-span-2">
              <label className="label">Pickup Location</label>
              <input className="input" required value={form.pickup_location} onChange={e=>setForm({...form, pickup_location:e.target.value})} />
            </div>
            <div className="md:col-span-2">
              <label className="label">Destination</label>
              <input className="input" required value={form.destination_location} onChange={e=>setForm({...form, destination_location:e.target.value})} />
            </div>
            <div className="md:col-span-2">
              <label className="label">Notes</label>
              <textarea className="input" rows={3} value={form.notes} onChange={e=>setForm({...form, notes:e.target.value})} />
            </div>
          </div>
          <div className="flex gap-2">
            <button className="btn btn-primary" type="submit" disabled={mutation.isPending}>Confirm Booking</button>
            <button type="button" className="btn" onClick={onCancel}>Cancel</button>
          </div>
          {mutation.isError && <div className="text-red-600 text-sm">Booking failed</div>}
        </form>
      </div>
    </div>
  );
}

export default function BookingApp() {
  const [selectedCar, setSelectedCar] = useState(null);
  const [booking, setBooking] = useState(null);

  if (booking) {
    return <SuccessView booking={booking} onBack={() => { setBooking(null); setSelectedCar(null); }} />;
  }

  return (
    <div className="max-w-6xl mx-auto p-4">
      <h1 className="text-2xl font-bold mb-4">Car Booking</h1>
      {!selectedCar ? (
        <CarsGrid onSelectCar={setSelectedCar} />
      ) : (
        <BookingForm car={selectedCar} onSuccess={setBooking} onCancel={() => setSelectedCar(null)} />
      )}
    </div>
  );
}

