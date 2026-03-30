import React, { useState, useEffect } from 'react';
import { BrowserRouter as Router, Routes, Route, NavLink, Link } from 'react-router-dom';
import axios from 'axios';
import {
  BarChart3,
  Users,
  Dog,
  Stethoscope,
  Syringe,
  Calendar,
  FileText,
  Plus,
  TrendingUp,
  Award,
  Search,
  CheckCircle,
  PlusCircle,
  ArrowRight,
  TrendingDown
} from 'lucide-react';
import { motion, AnimatePresence } from 'framer-motion';

const API_URL = 'http://localhost:5000/api';

// --- Components ---
const StatCard = ({ title, value, icon, color }) => (
  <motion.div
    whileHover={{ y: -5 }}
    className="glass-card p-6 flex items-center justify-between"
  >
    <div>
      <p className="text-gray-400 text-sm font-medium uppercase tracking-wider">{title}</p>
      <h3 className="text-2xl font-bold mt-1 text-white">{value}</h3>
    </div>
    <div className={`p-3 rounded-xl ${color} bg-opacity-20 text-white`}>
      {React.cloneElement(icon, { size: 24 })}
    </div>
  </motion.div>
);

const ManagementTable = ({ columns, data, title, onAdd }) => (
  <div className="glass-card overflow-hidden">
    <div className="p-6 border-b border-white/5 flex justify-between items-center bg-white/5">
      <h2 className="text-xl font-bold">{title}</h2>
      {onAdd && (
        <button onClick={onAdd} className="btn btn-primary flex items-center gap-2">
          <Plus size={18} /> Add New
        </button>
      )}
    </div>
    <div className="overflow-x-auto">
      <table className="w-full text-left">
        <thead>
          <tr className="border-b border-white/5 bg-white/5">
            {columns.map(col => (
              <th key={col.key} className="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">{col.label}</th>
            ))}
          </tr>
        </thead>
        <tbody className="divide-y divide-white/5">
          {data.map((row, idx) => (
            <motion.tr
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              transition={{ delay: idx * 0.05 }}
              key={idx}
              className="hover:bg-white/5 transition-colors"
            >
              {columns.map(col => (
                <td key={col.key} className="px-6 py-4 text-sm font-medium text-gray-300">
                  {col.render ? col.render(row) : row[col.key]}
                </td>
              ))}
            </motion.tr>
          ))}
        </tbody>
      </table>
    </div>
  </div>
);

// --- Pages ---
const Dashboard = () => {
  const [stats, setStats] = useState({ total_pets: 0, total_vaccinations: 0, total_revenue: 0, avg_pet_age: 0 });
  const [recentAppointments, setRecentAppointments] = useState([]);

  useEffect(() => {
    axios.get(`${API_URL}/reports/stats`).then(res => setStats(res.data));
    axios.get(`${API_URL}/appointments`).then(res => setRecentAppointments(res.data.slice(0, 5)));
  }, []);

  return (
    <div className="p-10 max-w-7xl mx-auto">
      <header className="mb-10">
        <h1 className="text-4xl font-bold mb-2">Pet Clinic <span className="text-indigo-400">Dashboard</span></h1>
        <p className="text-gray-400">Overview of clinical operations and analytics.</p>
      </header>

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <StatCard title="Total Pets" value={stats.total_pets} icon={<Dog />} color="bg-blue-500" />
        <StatCard title="Total Vaccinations" value={stats.total_vaccinations} icon={<Syringe />} color="bg-purple-500" />
        <StatCard title="Total Revenue" value={`$${Number(stats.total_revenue || 0).toLocaleString()}`} icon={<TrendingUp />} color="bg-emerald-500" />
        <StatCard title="Avg Pet Age" value={`${Number(stats.avg_pet_age || 0).toFixed(1)} years`} icon={<Award />} color="bg-orange-500" />
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div className="lg:col-span-2">
          <ManagementTable
            title="Recent Appointments"
            columns={[
              { key: 'pet_name', label: 'Pet Name' },
              { key: 'vet_name', label: 'Veterinarian' },
              { key: 'appointment_date', label: 'Date', render: (row) => new Date(row.appointment_date).toLocaleDateString() },
              {
                key: 'status', label: 'Status', render: (row) => (
                  <span className={`px-2 py-1 rounded-full text-xs font-bold ${row.status === 'Completed' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-yellow-500/20 text-yellow-400'
                    }`}>{row.status}</span>
                )
              }
            ]}
            data={recentAppointments}
          />
        </div>
        <div>
          <div className="glass-card p-6 h-full">
            <h2 className="text-xl font-bold mb-6">Vaccination Growth</h2>
            <div className="space-y-6">
              <div className="flex items-center justify-between border-b border-white/5 pb-4">
                <div className="flex items-center gap-3">
                  <div className="p-2 bg-indigo-500/10 text-indigo-400 rounded-lg"><PlusCircle size={20} /></div>
                  <div>
                    <h4 className="font-semibold">New Records</h4>
                    <p className="text-xs text-gray-500">Last 24 hours</p>
                  </div>
                </div>
                <span className="text-emerald-400 font-bold">+12.5%</span>
              </div>
              <div className="flex items-center justify-between">
                <div className="flex items-center gap-3">
                  <div className="p-2 bg-pink-500/10 text-pink-400 rounded-lg"><FileText size={20} /></div>
                  <div>
                    <h4 className="font-semibold">Reports Generated</h4>
                    <p className="text-xs text-gray-500">This Month</p>
                  </div>
                </div>
                <span className="text-emerald-400 font-bold">+5.2%</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

const OwnersPage = () => {
  const [data, setData] = useState([]);
  useEffect(() => { axios.get(`${API_URL}/owners`).then(res => setData(res.data)); }, []);
  return (
    <div className="p-10 max-w-7xl mx-auto">
      <ManagementTable
        title="Owner Directory"
        columns={[
          { key: 'owner_name', label: 'Name' },
          { key: 'email', label: 'Email' },
          { key: 'phone', label: 'Phone' },
          { key: 'address', label: 'Address' }
        ]}
        data={data}
      />
    </div>
  );
};

const PetsPage = () => {
  const [data, setData] = useState([]);
  useEffect(() => { axios.get(`${API_URL}/pets`).then(res => setData(res.data)); }, []);
  return (
    <div className="p-10 max-w-7xl mx-auto">
      <ManagementTable
        title="Registered Pets"
        columns={[
          { key: 'pet_name', label: 'Pet Name' },
          { key: 'species', label: 'Species' },
          { key: 'breed', label: 'Breed' },
          { key: 'age', label: 'Age' },
          { key: 'owner_name', label: 'Owner' }
        ]}
        data={data}
      />
    </div>
  );
};

const RecordsPage = () => {
  const [data, setData] = useState([]);
  useEffect(() => { axios.get(`${API_URL}/records`).then(res => setData(res.data)); }, []);
  return (
    <div className="p-10 max-w-7xl mx-auto">
      <ManagementTable
        title="Vaccination History"
        columns={[
          { key: 'pet_name', label: 'Pet' },
          { key: 'vaccine_name', label: 'Vaccine' },
          { key: 'vet_name', label: 'Veterinarian' },
          { key: 'vaccination_date', label: 'Date Administered', render: (row) => new Date(row.vaccination_date).toLocaleDateString() },
          {
            key: 'next_due_date', label: 'Next Due', render: (row) => (
              <span className="text-indigo-400 font-bold">{new Date(row.next_due_date).toLocaleDateString()}</span>
            )
          }
        ]}
        data={data}
      />
    </div>
  );
};

const ReportsPage = () => {
  const [revenue, setRevenue] = useState([]);
  useEffect(() => { axios.get(`${API_URL}/reports/revenue`).then(res => setRevenue(res.data)); }, []);
  return (
    <div className="p-10 max-w-7xl mx-auto">
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <ManagementTable
          title="Revenue Report"
          columns={[
            { key: 'vaccine_name', label: 'Vaccine Type' },
            { key: 'total_revenue', label: 'Total Sales ($)', render: (row) => Number(row.total_revenue).toLocaleString() }
          ]}
          data={revenue}
        />
        <div className="glass-card p-6 flex flex-col justify-center items-center text-center">
          <TrendingUp size={64} className="text-emerald-400 mb-4" />
          <h2 className="text-2xl font-bold mb-2">Clinic Performance</h2>
          <p className="text-gray-400 max-w-xs">Financial summary based on automated vaccination triggers and records.</p>
        </div>
      </div>
    </div>
  );
};

const Sidebar = () => {
  const links = [
    { to: '/', icon: <BarChart3 />, label: 'Dashboard' },
    { to: '/owners', icon: <Users />, label: 'Owners' },
    { to: '/pets', icon: <Dog />, label: 'Pets' },
    { to: '/records', icon: <FileText />, label: 'Vaccination Records' },
    { to: '/reports', icon: <TrendingUp />, label: 'Reports & Analytics' },
  ];

  return (
    <div className="w-72 h-screen glass-card rounded-none border-r border-white/10 flex flex-col fixed left-0 top-0">
      <div className="p-10">
        <div className="flex items-center gap-4">
          <div className="w-12 h-12 bg-indigo-500 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
            <Dog className="text-white" size={28} />
          </div>
          <span className="text-2xl font-bold tracking-tight">Pet<span className="text-indigo-400">Care</span></span>
        </div>
      </div>

      <nav className="flex-1 px-6 space-y-3 py-4">
        {links.map((link) => (
          <NavLink
            key={link.to}
            to={link.to}
            className={({ isActive }) =>
              `flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300 ${isActive ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-500/30' : 'text-gray-400 hover:bg-white/5'
              }`
            }
          >
            {link.icon}
            <span className="font-semibold text-lg">{link.label}</span>
          </NavLink>
        ))}
      </nav>

      <div className="p-8 border-t border-white/5">
        <div className="flex items-center gap-4 p-4 rounded-2xl bg-white/5">
          <div className="w-10 h-10 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 border-2 border-white/10"></div>
          <div>
            <p className="text-sm font-bold">Admin Staff</p>
            <div className="flex items-center gap-1">
              <div className="w-2 h-2 rounded-full bg-emerald-500"></div>
              <p className="text-[10px] text-gray-500 uppercase font-black tracking-tighter">Online</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

function App() {
  return (
    <Router>
      <div className="flex bg-transparent">
        <Sidebar />
        <main className="flex-1 ml-72 min-h-screen">
          <AnimatePresence mode="wait">
            <Routes>
              <Route path="/" element={<Dashboard />} />
              <Route path="/owners" element={<OwnersPage />} />
              <Route path="/pets" element={<PetsPage />} />
              <Route path="/records" element={<RecordsPage />} />
              <Route path="/reports" element={<ReportsPage />} />
            </Routes>
          </AnimatePresence>
        </main>
      </div>
    </Router>
  );
}

export default App;
