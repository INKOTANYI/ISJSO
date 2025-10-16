import React from 'react';
import { createRoot } from 'react-dom/client';

function App() {
  const [jobs, setJobs] = React.useState([]);
  const [loading, setLoading] = React.useState(true);
  const [error, setError] = React.useState(null);

  React.useEffect(() => {
    fetch('/api/jobs')
      .then(async (res) => {
        if (!res.ok) throw new Error('Failed to fetch jobs');
        return res.json();
      })
      .then((data) => {
        setJobs(data.jobs ?? []);
        setLoading(false);
      })
      .catch((err) => {
        setError(err.message);
        setLoading(false);
      });
  }, []);

  return (
    <div style={{ fontFamily: 'system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica, Arial, Apple Color Emoji, Segoe UI Emoji' }}>
      <header style={{ padding: '16px', borderBottom: '1px solid #eee' }}>
        <h1 style={{ margin: 0 }}>Job Portal (React + Mock API)</h1>
      </header>
      <main style={{ padding: '16px', maxWidth: 900, margin: '0 auto' }}>
        {loading && <p>Loading jobs...</p>}
        {error && <p style={{ color: 'crimson' }}>Error: {error}</p>}
        {!loading && !error && (
          <ul style={{ listStyle: 'none', padding: 0, margin: 0, display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(260px, 1fr))', gap: 16 }}>
            {jobs.map((job) => (
              <li key={job.id} style={{ border: '1px solid #e5e7eb', borderRadius: 8, padding: 16 }}>
                <h3 style={{ marginTop: 0 }}>{job.title}</h3>
                <p style={{ marginBottom: 8 }}>{job.description}</p>
                <p style={{ marginTop: 0, color: '#6b7280' }}>{job.type} · ${'{'}job.salary{'}'}</p>
                <p style={{ marginTop: 4, fontSize: 12, color: '#6b7280' }}>Deadline: {new Date(job.deadline).toLocaleDateString()}</p>
              </li>
            ))}
          </ul>
        )}
      </main>
    </div>
  );
}

const container = document.getElementById('root') ?? (() => {
  const d = document.createElement('div');
  d.id = 'root';
  document.body.appendChild(d);
  return d;
})();

createRoot(container).render(<App />);
