import express from 'express';
import cors from 'cors';

const app = express();
const port = Number(process.env.PORT) || 5055;

app.use(cors({ origin: '*'}));
app.use(express.json());

// In-memory jobs data
let jobs = [
  {
    id: 1,
    title: 'Frontend Engineer',
    description: 'Build delightful UIs with React and TypeScript.',
    requirements: '3+ years React, strong CSS, testing',
    salary: 95000,
    type: 'Full Time',
    deadline: new Date(Date.now() + 1000*60*60*24*30).toISOString()
  },
  {
    id: 2,
    title: 'Backend Engineer',
    description: 'Design REST APIs and services in Node or PHP.',
    requirements: 'API design, SQL, caching, queues',
    salary: 105000,
    type: 'Full Time',
    deadline: new Date(Date.now() + 1000*60*60*24*45).toISOString()
  },
  {
    id: 3,
    title: 'Data Analyst',
    description: 'Turn data into insights and dashboards.',
    requirements: 'SQL, Python/R, BI tools',
    salary: 80000,
    type: 'Part Time',
    deadline: new Date(Date.now() + 1000*60*60*24*20).toISOString()
  }
];

app.get('/api/health', (_req, res) => {
  res.json({ status: 'ok' });
});

app.get('/api/jobs', (_req, res) => {
  res.json({ jobs });
});

app.get('/api/jobs/:id', (req, res) => {
  const id = Number(req.params.id);
  const job = jobs.find(j => j.id === id);
  if (!job) return res.status(404).json({ message: 'Job not found' });
  res.json({ job });
});

app.post('/api/jobs', (req, res) => {
  const { title, description, requirements, salary, type, deadline } = req.body || {};
  if (!title || !description) {
    return res.status(400).json({ message: 'title and description are required' });
  }
  const nextId = (jobs.at(-1)?.id ?? 0) + 1;
  const job = { id: nextId, title, description, requirements: requirements ?? '', salary: Number(salary) || 0, type: type ?? 'Full Time', deadline: deadline ?? new Date().toISOString() };
  jobs.push(job);
  res.status(201).json({ job });
});

function startServer(startPort, maxAttempts = 10) {
  let attempt = 0;
  function listen(p) {
    const server = app.listen(p, () => {
      console.log(`Mock API listening on http://localhost:${p}`);
    });
    server.on('error', (err) => {
      if (err.code === 'EADDRINUSE' && attempt < maxAttempts) {
        attempt += 1;
        const next = p + 1;
        console.warn(`Port ${p} in use, retrying on ${next} (attempt ${attempt}/${maxAttempts})`);
        setTimeout(() => listen(next), 100);
      } else {
        console.error('Failed to start server:', err);
        process.exit(1);
      }
    });
  }
  listen(startPort);
}

startServer(port);
