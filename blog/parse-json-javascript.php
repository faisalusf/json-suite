<!DOCTYPE html>
<html lang="en">
<head>
  <script src="https://analytics.ahrefs.com/analytics.js" data-key="iJ/qbw6nPp3opq2/pUKmrw" async></script>
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3368435581850192" crossorigin="anonymous"></script>
  <meta charset="UTF-8">
  <script>!function(){var t=localStorage.getItem("theme"),d=window.matchMedia("(prefers-color-scheme: dark)").matches;if(t==="dark"||(t===null&&d))document.documentElement.classList.add("dark")}()</script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="index, follow">
  <meta name="author" content="JSON Suite">
  <title>How to Parse JSON in JavaScript — Complete Guide | JSON Suite</title>
  <meta name="description" content="Learn how to parse, stringify, and work with JSON in JavaScript and Node.js. Covers JSON.parse, JSON.stringify, fetch API, error handling, TypeScript, streaming, and performance optimization.">
  <link rel="canonical" href="https://jsonsuit.com/blog/parse-json-javascript">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/parse-json-javascript">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/parse-json-javascript">
  <meta property="og:type" content="article">
  <meta property="og:title" content="How to Parse JSON in JavaScript — Complete Guide">
  <meta property="og:description" content="Master JSON.parse, JSON.stringify, fetch API, TypeScript integration, streaming, and performance optimization.">
  <meta property="og:url" content="https://jsonsuit.com/blog/parse-json-javascript">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="How to Parse JSON in JavaScript">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"How to Parse JSON in JavaScript — Complete Guide","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-07-15","dateModified":"2024-06-20","description":"Learn how to parse and work with JSON in JavaScript and Node.js with comprehensive examples."}</script>
  <style>*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}:root{--bg:#f0f2f5;--surface:#fff;--border:#d1d5db;--text:#1f2937;--muted:#4b5563;--accent:#6c5ce7;--radius:10px}html{font-size:15px}body{font-family:system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--text);line-height:1.6;min-height:100vh;display:flex;flex-direction:column;padding-top:52px}body.nav-ready{padding-top:0}html.dark,body.dark{--bg:#0f1117;--surface:#1a1d27;--border:#2a2d3a;--text:#e1e4ed;--muted:#a1a5b8}html.dark body,body.dark{background:var(--bg);color:var(--text)}.navbar{background:var(--surface);border-bottom:1px solid var(--border);padding:0 1.5rem;display:flex;align-items:center;gap:1rem;position:sticky;top:0;z-index:100;min-height:52px}.container{max-width:1280px;margin:0 auto;padding:1.5rem;flex:1;width:100%}</style>
  <link rel="stylesheet" href="../assets/css/style.css?v=30" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="../assets/css/style.css?v=30"></noscript>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap"></noscript>
</head>
<body class="nav-ready">
  
  <?php $activePage = 'blog'; include '../includes/navbar.php'; ?>

  <div class="container" style="max-width:800px">
    <div style="margin-top:1rem"><a href="../" style="font-size:.82rem">← Home</a> · <a href="./" style="font-size:.82rem">Blog</a></div>
    <article style="margin-top:1.5rem">
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">How to Parse JSON in JavaScript — Complete Guide</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: July 15, 2024 · Last updated: June 20, 2024 · 14 min read</p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON is native to JavaScript — the format was literally derived from JavaScript object syntax. Despite that, there are important rules, patterns, and best practices to understand when parsing and serializing JSON in JavaScript and Node.js. This comprehensive guide covers everything from basics to advanced topics like TypeScript integration, streaming, and performance optimization.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON.parse() — Converting Strings to Objects</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><code>JSON.parse()</code> converts a JSON string into a JavaScript value (object, array, string, number, boolean, or null). It's the primary method for deserializing JSON data.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">const jsonString = '{"name": "Alice", "age": 30, "active": true}';
const data = JSON.parse(jsonString);

console.log(data.name);   // "Alice"
console.log(data.age);    // 30
console.log(typeof data); // "object"

// Parsing arrays
const arrayJson = '[1, 2, 3, "four", true]';
const arr = JSON.parse(arrayJson);
console.log(arr[3]); // "four"

// Parsing primitive values
JSON.parse('"hello"');  // "hello" (string)
JSON.parse('42');       // 42 (number)
JSON.parse('true');     // true (boolean)
JSON.parse('null');     // null</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON.stringify() — Converting Objects to Strings</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><code>JSON.stringify()</code> converts a JavaScript value into a JSON string. It accepts three arguments: the value, an optional replacer, and an optional space value for formatting.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">const user = { name: "Bob", age: 25, active: true };

// Compact output (default)
console.log(JSON.stringify(user));
// {"name":"Bob","age":25,"active":true}

// Pretty-printed with 2-space indentation
console.log(JSON.stringify(user, null, 2));
// {
//   "name": "Bob",
//   "age": 25,
//   "active": true
// }

// Using tab indentation
console.log(JSON.stringify(user, null, '\t'));

// Using a replacer array to include only specific keys
console.log(JSON.stringify(user, ['name', 'age']));
// {"name":"Bob","age":25}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">What Gets Dropped or Transformed by JSON.stringify()</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Some JavaScript values cannot be represented in JSON and are silently omitted or transformed. Understanding this is critical to avoid data loss:</p>
        <div class="example-box" style="margin:.5rem 0 1rem">const obj = {
  name: "Alice",
  fn: () => "hello",     // functions → dropped
  undef: undefined,       // undefined → dropped
  sym: Symbol("x"),       // symbols → dropped
  date: new Date(),       // Date → converted to ISO string
  nan: NaN,               // NaN → becomes null
  inf: Infinity,          // Infinity → becomes null
  negInf: -Infinity,      // -Infinity → becomes null
  bigInt: 123n,           // BigInt → throws TypeError!
  regex: /pattern/gi,     // RegExp → becomes {}
  map: new Map([['a', 1]]), // Map → becomes {}
  set: new Set([1, 2, 3])   // Set → becomes {}
};

console.log(JSON.stringify(obj, null, 2));
// {
//   "name": "Alice",
//   "date": "2025-07-15T10:30:00.000Z",
//   "nan": null,
//   "inf": null,
//   "negInf": null,
//   "regex": {},
//   "map": {},
//   "set": {}
// }</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Important:</strong> BigInt values throw a TypeError. You must handle them explicitly with a replacer function or convert them to strings before stringifying.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Comprehensive Error Handling Patterns</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><code>JSON.parse()</code> throws a <code>SyntaxError</code> if the input is invalid. Robust error handling is essential when processing external data.</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Basic Try-Catch Pattern</h3>
        <div class="example-box" style="margin:.5rem 0 1rem">function safeParseJSON(str) {
  try {
    return { data: JSON.parse(str), error: null };
  } catch (err) {
    return { data: null, error: err.message };
  }
}

const { data, error } = safeParseJSON('{"broken": }');
if (error) {
  console.error("Failed to parse JSON:", error);
  // "Failed to parse JSON: Unexpected token } in JSON at position 11"
}</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Generic Safe Parser with Default Value</h3>
        <div class="example-box" style="margin:.5rem 0 1rem">function parseJSONWithDefault(str, defaultValue = null) {
  try {
    return JSON.parse(str);
  } catch {
    return defaultValue;
  }
}

// Returns parsed object or default
const config = parseJSONWithDefault(userInput, { theme: 'light' });</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Typed Error Handling with Custom Errors</h3>
        <div class="example-box" style="margin:.5rem 0 1rem">class JSONParseError extends Error {
  constructor(message, originalError, input) {
    super(message);
    this.name = 'JSONParseError';
    this.originalError = originalError;
    this.input = input.substring(0, 100); // Truncate for logging
  }
}

function parseJSONStrict(str) {
  if (typeof str !== 'string') {
    throw new JSONParseError('Input must be a string', null, String(str));
  }
  
  try {
    return JSON.parse(str);
  } catch (err) {
    throw new JSONParseError(
      `Invalid JSON: ${err.message}`,
      err,
      str
    );
  }
}</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Async Error Handling Pattern</h3>
        <div class="example-box" style="margin:.5rem 0 1rem">async function fetchAndParseJSON(url) {
  const response = await fetch(url);
  
  if (!response.ok) {
    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
  }
  
  const text = await response.text();
  
  try {
    return JSON.parse(text);
  } catch (err) {
    throw new Error(`Invalid JSON from ${url}: ${err.message}`);
  }
}

// Usage with error handling
try {
  const data = await fetchAndParseJSON('/api/users');
} catch (err) {
  if (err.message.includes('Invalid JSON')) {
    console.error('Server returned malformed data');
  } else {
    console.error('Network or server error:', err.message);
  }
}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Fetching JSON with fetch() and axios</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">The most common real-world usage is fetching JSON from APIs. Here are patterns for both fetch and axios.</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Using fetch() — Browser and Node.js 18+</h3>
        <div class="example-box" style="margin:.5rem 0 1rem">// Basic GET request
async function getUser(id) {
  const response = await fetch(`https://api.example.com/users/${id}`);
  
  if (!response.ok) {
    throw new Error(`HTTP error: ${response.status}`);
  }
  
  return response.json(); // Automatically parses JSON
}

// POST request with JSON body
async function createUser(userData) {
  const response = await fetch('https://api.example.com/users', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': 'Bearer token123'
    },
    body: JSON.stringify(userData)
  });
  
  if (!response.ok) {
    const error = await response.json();
    throw new Error(error.message || 'Request failed');
  }
  
  return response.json();
}

// With timeout using AbortController
async function fetchWithTimeout(url, timeout = 5000) {
  const controller = new AbortController();
  const timeoutId = setTimeout(() => controller.abort(), timeout);
  
  try {
    const response = await fetch(url, { signal: controller.signal });
    return response.json();
  } finally {
    clearTimeout(timeoutId);
  }
}</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Using axios</h3>
        <div class="example-box" style="margin:.5rem 0 1rem">import axios from 'axios';

// axios automatically parses JSON responses
const response = await axios.get('https://api.example.com/users/1');
console.log(response.data); // Already parsed object

// POST with automatic JSON serialization
const newUser = await axios.post('https://api.example.com/users', {
  name: 'Alice',
  email: 'alice@example.com'
});

// With interceptors for global error handling
axios.interceptors.response.use(
  response => response,
  error => {
    if (error.response?.status === 401) {
      // Handle authentication error
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Using the Reviver Function</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">The second argument to <code>JSON.parse()</code> is a reviver — a function called for each key/value pair that lets you transform values during parsing. This is powerful for type conversion.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">// Converting date strings to Date objects
const json = '{"name": "Alice", "createdAt": "2025-01-15T10:00:00Z"}';

const data = JSON.parse(json, (key, value) => {
  // Check if value looks like an ISO date string
  if (typeof value === 'string' && /^\d{4}-\d{2}-\d{2}T/.test(value)) {
    return new Date(value);
  }
  return value;
});

console.log(data.createdAt instanceof Date); // true
console.log(data.createdAt.getFullYear());   // 2025</div>

        <div class="example-box" style="margin:.5rem 0 1rem">// More complex reviver with multiple transformations
function createReviver(dateFields, numberFields) {
  return (key, value) => {
    if (dateFields.includes(key) && typeof value === 'string') {
      return new Date(value);
    }
    if (numberFields.includes(key) && typeof value === 'string') {
      return parseFloat(value);
    }
    return value;
  };
}

const jsonData = '{"id": "123", "price": "19.99", "createdAt": "2025-01-15"}';
const reviver = createReviver(['createdAt'], ['id', 'price']);
const product = JSON.parse(jsonData, reviver);

console.log(typeof product.id);        // "number"
console.log(typeof product.price);     // "number"
console.log(product.createdAt);        // Date object</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Using the Replacer Function</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">The replacer in <code>JSON.stringify()</code> lets you filter or transform values during serialization.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">const user = {
  id: 1,
  name: "Alice",
  password: "secret123",
  email: "alice@example.com",
  createdAt: new Date(),
  balance: 123n // BigInt
};

// Filter out sensitive fields and handle special types
function secureReplacer(key, value) {
  // Remove sensitive fields
  if (key === 'password') return undefined;
  
  // Convert BigInt to string
  if (typeof value === 'bigint') return value.toString();
  
  // Convert Date to timestamp
  if (value instanceof Date) return value.toISOString();
  
  return value;
}

console.log(JSON.stringify(user, secureReplacer, 2));
// {
//   "id": 1,
//   "name": "Alice",
//   "email": "alice@example.com",
//   "createdAt": "2025-07-15T10:30:00.000Z",
//   "balance": "123"
// }</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">TypeScript JSON Handling</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">TypeScript adds type safety to JSON operations, but requires careful handling since <code>JSON.parse()</code> returns <code>any</code> by default.</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Defining Interfaces for JSON Data</h3>
        <div class="example-box" style="margin:.5rem 0 1rem">interface User {
  id: number;
  name: string;
  email: string;
  createdAt: string; // Dates come as strings in JSON
  roles: string[];
}

interface ApiResponse&lt;T&gt; {
  data: T;
  status: 'success' | 'error';
  message?: string;
}

// Type assertion (simple but unsafe)
const user = JSON.parse(jsonString) as User;

// Better: generic parse function with type parameter
function parseJSON&lt;T&gt;(json: string): T {
  return JSON.parse(json);
}

const user = parseJSON&lt;User&gt;(jsonString);</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Type Guards for Runtime Validation</h3>
        <div class="example-box" style="margin:.5rem 0 1rem">interface User {
  id: number;
  name: string;
  email: string;
}

// Type guard function
function isUser(obj: unknown): obj is User {
  return (
    typeof obj === 'object' &&
    obj !== null &&
    typeof (obj as User).id === 'number' &&
    typeof (obj as User).name === 'string' &&
    typeof (obj as User).email === 'string'
  );
}

// Safe parse with validation
function parseUser(json: string): User | null {
  try {
    const parsed = JSON.parse(json);
    if (isUser(parsed)) {
      return parsed;
    }
    console.error('Invalid user data structure');
    return null;
  } catch {
    console.error('Invalid JSON');
    return null;
  }
}

const user = parseUser(jsonString);
if (user) {
  // TypeScript knows user is User here
  console.log(user.name);
}</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Using Zod for Schema Validation</h3>
        <div class="example-box" style="margin:.5rem 0 1rem">import { z } from 'zod';

// Define schema
const UserSchema = z.object({
  id: z.number(),
  name: z.string().min(1),
  email: z.string().email(),
  createdAt: z.string().datetime(),
  roles: z.array(z.string())
});

type User = z.infer&lt;typeof UserSchema&gt;;

// Parse and validate in one step
function parseAndValidateUser(json: string): User {
  const parsed = JSON.parse(json);
  return UserSchema.parse(parsed); // Throws if invalid
}

// Safe version that returns result object
function safeParseUser(json: string) {
  try {
    const parsed = JSON.parse(json);
    return UserSchema.safeParse(parsed);
  } catch {
    return { success: false, error: new Error('Invalid JSON') };
  }
}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON Streaming for Large Data</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Standard <code>JSON.parse()</code> loads the entire string into memory before parsing. For large datasets, streaming parsers process data incrementally.</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">NDJSON (Newline Delimited JSON)</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">NDJSON is a format where each line is a separate JSON object, making it ideal for streaming:</p>
        <div class="example-box" style="margin:.5rem 0 1rem">// NDJSON format (each line is valid JSON)
// {"id": 1, "name": "Alice"}
// {"id": 2, "name": "Bob"}
// {"id": 3, "name": "Charlie"}

// Processing NDJSON stream
async function processNDJSON(url) {
  const response = await fetch(url);
  const reader = response.body.getReader();
  const decoder = new TextDecoder();
  let buffer = '';
  
  while (true) {
    const { done, value } = await reader.read();
    if (done) break;
    
    buffer += decoder.decode(value, { stream: true });
    const lines = buffer.split('\n');
    buffer = lines.pop(); // Keep incomplete line in buffer
    
    for (const line of lines) {
      if (line.trim()) {
        const obj = JSON.parse(line);
        console.log('Received:', obj);
      }
    }
  }
}</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Using stream-json for Node.js</h3>
        <div class="example-box" style="margin:.5rem 0 1rem">import { parser } from 'stream-json';
import { pick } from 'stream-json/filters/Pick';
import { streamArray } from 'stream-json/streamers/StreamArray';
import { createReadStream } from 'fs';
import { pipeline } from 'stream/promises';

// Process a large JSON array without loading it all into memory
async function processLargeArray(filePath) {
  const jsonStream = createReadStream(filePath)
    .pipe(parser())
    .pipe(streamArray());
  
  for await (const { value } of jsonStream) {
    // Process each item individually
    console.log(value);
  }
}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Deep Cloning Objects with JSON</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">A quick (but limited) way to deep clone a plain object is to serialize then parse it:</p>
        <div class="example-box" style="margin:.5rem 0 1rem">const original = { a: 1, b: { c: [1, 2, 3] } };
const clone = JSON.parse(JSON.stringify(original));

clone.b.c.push(4);
console.log(original.b.c); // [1, 2, 3] — unaffected
console.log(clone.b.c);    // [1, 2, 3, 4]</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Limitations of JSON cloning:</strong></p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>Loses functions, undefined, symbols</li>
          <li>Converts Dates to strings</li>
          <li>Cannot handle circular references (throws error)</li>
          <li>Loses prototype chain</li>
          <li>Map and Set become empty objects</li>
        </ul>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">For production code, prefer <code>structuredClone()</code> (available in modern browsers and Node.js 17+) which handles Dates, Maps, Sets, and circular references correctly:</p>
        <div class="example-box" style="margin:.5rem 0 1rem">const original = {
  date: new Date(),
  map: new Map([['a', 1]]),
  set: new Set([1, 2, 3])
};

const clone = structuredClone(original);
console.log(clone.date instanceof Date); // true
console.log(clone.map instanceof Map);   // true</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Performance Optimization</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">For performance-critical applications, consider these optimization strategies:</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Lazy Parsing with Reviver</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Use the reviver to skip processing of unneeded data:</p>
        <div class="example-box" style="margin:.5rem 0 1rem">// Only extract specific fields from large JSON
const neededFields = new Set(['id', 'name', 'status']);

const result = JSON.parse(largeJson, (key, value) => {
  // Skip nested objects we don't need
  if (key === 'metadata' || key === 'history') {
    return undefined; // Removes from result
  }
  return value;
});</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Web Workers for Heavy Parsing</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Move JSON parsing off the main thread to prevent UI blocking:</p>
        <div class="example-box" style="margin:.5rem 0 1rem">// worker.js
self.onmessage = (e) => {
  const data = JSON.parse(e.data);
  self.postMessage(data);
};

// main.js
const worker = new Worker('worker.js');

worker.onmessage = (e) => {
  console.log('Parsed data:', e.data);
};

// Parse in background
worker.postMessage(largeJsonString);</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Performance Benchmarks</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Typical parsing speeds on modern hardware (Node.js v20):</p>
        <div class="table-wrap">
          <table>
            <thead><tr><th>JSON Size</th><th>Parse Time</th><th>Stringify Time</th></tr></thead>
            <tbody>
              <tr><td>1 KB</td><td>&lt;0.1 ms</td><td>&lt;0.1 ms</td></tr>
              <tr><td>100 KB</td><td>~1 ms</td><td>~2 ms</td></tr>
              <tr><td>1 MB</td><td>~10 ms</td><td>~15 ms</td></tr>
              <tr><td>10 MB</td><td>~80 ms</td><td>~120 ms</td></tr>
              <tr><td>100 MB</td><td>~800 ms</td><td>~1200 ms</td></tr>
            </tbody>
          </table>
        </div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem;margin-top:1rem">For JSON larger than 10MB, consider streaming parsers or paginated APIs to avoid memory issues and UI freezing.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Reading JSON Files in Node.js</h2>
        <div class="example-box" style="margin:.5rem 0 1rem">// Modern Node.js (v20+) — import assertion
import data from "./config.json" with { type: "json" };

// Node.js v17+ — import assertion (older syntax)
import data from "./config.json" assert { type: "json" };

// All Node.js versions — synchronous
import { readFileSync } from "fs";
const raw = readFileSync("./data.json", "utf8");
const data = JSON.parse(raw);

// All Node.js versions — async
import { readFile } from "fs/promises";
const raw = await readFile("./data.json", "utf8");
const data = JSON.parse(raw);

// Using require (CommonJS)
const config = require('./config.json');</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Try Our JSON Tools</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Need to validate, format, or debug JSON before working with it in JavaScript?</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li><a href="../json-formatter">JSON Formatter</a> — instantly pretty-print and validate JSON with syntax highlighting</li>
          <li><a href="../json-tree">JSON Tree Viewer</a> — navigate nested objects visually with expand/collapse</li>
          <li><a href="../fix-json">Fix JSON</a> — repair malformed JSON automatically</li>
          <li><a href="../json-path">JSON Path Tester</a> — test JSONPath expressions live</li>
          <li><a href="../json-diff">JSON Diff</a> — compare two JSON documents side by side</li>
        </ul>
      </div>
    </article>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="parse-json-python">How to Parse JSON in Python</a></p>
      <p style="margin-bottom:.35rem"><a href="flatten-nested-json">How to Flatten Nested JSON</a></p>
      <p style="margin-bottom:.35rem"><a href="what-is-jwt">What is JWT — How Token Authentication Works</a></p>
      <p style="margin-bottom:.35rem"><a href="common-json-errors">10+ Common JSON Errors and How to Fix Them</a></p>
      <p style="margin-bottom:.35rem"><a href="json-stringify-parse-explained">JSON.stringify and JSON.parse Explained</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
