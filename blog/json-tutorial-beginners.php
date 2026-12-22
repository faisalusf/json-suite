<?php
$pageTitle = "JSON Tutorial for Beginners - Learn JSON Step by Step";
$pageDescription = "A beginner-friendly JSON tutorial. Learn JSON syntax, data types, and how to use JSON in your projects with simple, easy-to-follow examples.";
$canonicalURL = "https://jsonsuit.com/blog/json-tutorial-beginners";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <meta name="keywords" content="JSON tutorial, learn JSON, JSON for beginners, JSON basics, JSON examples, JSON syntax tutorial">
    <link rel="canonical" href="<?php echo $canonicalURL; ?>">

    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo $pageTitle; ?>">
    <meta property="og:description" content="<?php echo $pageDescription; ?>">
    <meta property="og:url" content="<?php echo $canonicalURL; ?>">
    <meta property="og:type" content="article">
    <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="en_US">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $pageTitle; ?>">
    <meta name="twitter:description" content="<?php echo $pageDescription; ?>">
    <meta name="twitter:site" content="@jsonsuite">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="icon" type="image/svg+xml" href="/assets/icons/icon-192.svg">
    <link rel="apple-touch-icon" href="/assets/icons/icon-192.svg">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/style.css">

    <!-- Schema.org Article -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "<?php echo $pageTitle; ?>",
        "description": "<?php echo $pageDescription; ?>",
        "author": {
            "@type": "Organization",
            "name": "JSON Suit"
        },
        "publisher": {
            "@type": "Organization",
            "name": "JSON Suit",
            "logo": {
                "@type": "ImageObject",
                "url": "https://jsonsuit.com/assets/icons/icon-192.svg"
            }
        },
        "datePublished": "2024-01-15",
        "dateModified": "2024-01-15",
        "mainEntityOfPage": "<?php echo $canonicalURL; ?>"
    }
    </script>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <main class="container py-5">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item"><a href="/blog/">Blog</a></li>
                <li class="breadcrumb-item active">JSON Tutorial for Beginners</li>
            </ol>
        </nav>

        <article class="row justify-content-center">
            <div class="col-lg-9">
                <header class="mb-5">
                    <h1 class="display-5 fw-bold mb-3">JSON Tutorial for Beginners</h1>
                    <p class="lead text-secondary">Learn JSON from scratch with simple, step-by-step examples. No prior experience required.</p>
                    <div class="text-muted small">
                        <i class="bi bi-clock me-1"></i> 12 min read
                        <span class="mx-2">|</span>
                        <i class="bi bi-calendar me-1"></i> Updated January 2024
                    </div>
                </header>

                <!-- Table of Contents -->
                <div class="card mb-5">
                    <div class="card-header bg-light">
                        <h2 class="h6 mb-0"><i class="bi bi-list-ul me-2"></i>Table of Contents</h2>
                    </div>
                    <div class="card-body">
                        <ol class="mb-0">
                            <li><a href="#what-is-json">What is JSON?</a></li>
                            <li><a href="#why-learn-json">Why Learn JSON?</a></li>
                            <li><a href="#your-first-json">Your First JSON</a></li>
                            <li><a href="#json-syntax-rules">JSON Syntax Rules</a></li>
                            <li><a href="#json-data-types">JSON Data Types</a></li>
                            <li><a href="#json-objects">JSON Objects</a></li>
                            <li><a href="#json-arrays">JSON Arrays</a></li>
                            <li><a href="#nested-json">Nested JSON</a></li>
                            <li><a href="#using-json-javascript">Using JSON in JavaScript</a></li>
                            <li><a href="#common-mistakes">Common Mistakes to Avoid</a></li>
                            <li><a href="#practice-exercises">Practice Exercises</a></li>
                        </ol>
                    </div>
                </div>

                <!-- What is JSON -->
                <section id="what-is-json" class="mb-5">
                    <h2 class="h3 fw-bold mb-4">1. What is JSON?</h2>
                    
                    <p><strong>JSON</strong> stands for <strong>JavaScript Object Notation</strong>. It's a simple way to store and exchange data using plain text that both humans and computers can easily read.</p>
                    
                    <p>Think of JSON like a standardized form. Just as a form has labeled fields (Name: ___, Age: ___), JSON has labeled data:</p>
                    
                    <pre class="bg-dark text-light p-4 rounded"><code>{
  "name": "John",
  "age": 30
}</code></pre>
                    
                    <p>That's it! You just saw your first JSON. It describes a person with a name "John" and age 30.</p>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-lightbulb me-2"></i>
                        <strong>Key Point:</strong> JSON is just text. It's not a programming language—it's a data format that almost every programming language can read and write.
                    </div>
                </section>

                <!-- Why Learn JSON -->
                <section id="why-learn-json" class="mb-5">
                    <h2 class="h3 fw-bold mb-4">2. Why Learn JSON?</h2>
                    
                    <p>JSON is everywhere in modern software development:</p>
                    
                    <ul>
                        <li><strong>Web APIs:</strong> When websites talk to servers, they usually exchange JSON data</li>
                        <li><strong>Configuration Files:</strong> Many apps store settings in JSON files</li>
                        <li><strong>Databases:</strong> NoSQL databases like MongoDB store data as JSON</li>
                        <li><strong>Mobile Apps:</strong> iOS and Android apps use JSON for data exchange</li>
                    </ul>
                    
                    <p>If you're learning web development, mobile development, or working with APIs, you'll encounter JSON daily.</p>
                </section>

                <!-- Your First JSON -->
                <section id="your-first-json" class="mb-5">
                    <h2 class="h3 fw-bold mb-4">3. Your First JSON</h2>
                    
                    <p>Let's build JSON step by step. We'll describe a book:</p>
                    
                    <h4>Step 1: Start with curly braces</h4>
                    <p>All JSON objects start and end with curly braces <code>{ }</code></p>
                    <pre class="bg-dark text-light p-4 rounded"><code>{ }</code></pre>
                    
                    <h4>Step 2: Add a property</h4>
                    <p>Properties have a name (key) and a value, separated by a colon:</p>
                    <pre class="bg-dark text-light p-4 rounded"><code>{
  "title": "The Great Gatsby"
}</code></pre>
                    
                    <h4>Step 3: Add more properties</h4>
                    <p>Separate multiple properties with commas:</p>
                    <pre class="bg-dark text-light p-4 rounded"><code>{
  "title": "The Great Gatsby",
  "author": "F. Scott Fitzgerald",
  "year": 1925,
  "available": true
}</code></pre>
                    
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>
                        <strong>Congratulations!</strong> You just wrote valid JSON describing a book with its title, author, publication year, and availability status.
                    </div>
                    
                    <p><a href="/json-formatter" class="btn btn-primary btn-sm"><i class="bi bi-check2-circle me-1"></i> Try it in our JSON Formatter</a></p>
                </section>

                <!-- JSON Syntax Rules -->
                <section id="json-syntax-rules" class="mb-5">
                    <h2 class="h3 fw-bold mb-4">4. JSON Syntax Rules</h2>
                    
                    <p>JSON has strict rules. Break any of these and your JSON becomes invalid:</p>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Rule</th>
                                    <th><i class="bi bi-check-circle text-success"></i> Correct</th>
                                    <th><i class="bi bi-x-circle text-danger"></i> Wrong</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Keys must be in double quotes</td>
                                    <td><code>"name": "John"</code></td>
                                    <td><code>name: "John"</code></td>
                                </tr>
                                <tr>
                                    <td>Strings must use double quotes</td>
                                    <td><code>"city": "Paris"</code></td>
                                    <td><code>"city": 'Paris'</code></td>
                                </tr>
                                <tr>
                                    <td>No trailing commas</td>
                                    <td><code>{"a": 1, "b": 2}</code></td>
                                    <td><code>{"a": 1, "b": 2,}</code></td>
                                </tr>
                                <tr>
                                    <td>No comments allowed</td>
                                    <td><code>{"a": 1}</code></td>
                                    <td><code>{"a": 1} // comment</code></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Most Common Mistake:</strong> Using single quotes instead of double quotes. JSON <em>only</em> accepts double quotes.
                    </div>
                </section>

                <!-- JSON Data Types -->
                <section id="json-data-types" class="mb-5">
                    <h2 class="h3 fw-bold mb-4">5. JSON Data Types</h2>
                    
                    <p>JSON supports exactly six data types:</p>
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="bi bi-fonts text-primary me-2"></i>String</h5>
                                    <p class="card-text">Text in double quotes</p>
                                    <code>"Hello World"</code>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="bi bi-123 text-primary me-2"></i>Number</h5>
                                    <p class="card-text">Integer or decimal (no quotes)</p>
                                    <code>42</code> or <code>3.14</code>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="bi bi-toggle-on text-primary me-2"></i>Boolean</h5>
                                    <p class="card-text">True or false (lowercase, no quotes)</p>
                                    <code>true</code> or <code>false</code>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="bi bi-x-circle text-primary me-2"></i>Null</h5>
                                    <p class="card-text">Empty or unknown value</p>
                                    <code>null</code>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="bi bi-braces text-primary me-2"></i>Object</h5>
                                    <p class="card-text">Collection of key-value pairs</p>
                                    <code>{"key": "value"}</code>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="bi bi-list-ol text-primary me-2"></i>Array</h5>
                                    <p class="card-text">Ordered list of values</p>
                                    <code>[1, 2, 3]</code>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <h4 class="mt-4">Example with All Data Types</h4>
                    <pre class="bg-dark text-light p-4 rounded"><code>{
  "name": "Alice",           // String
  "age": 28,                 // Number
  "isStudent": false,        // Boolean
  "middleName": null,        // Null
  "address": {               // Object
    "city": "Boston",
    "zip": "02101"
  },
  "hobbies": ["reading", "gaming"]  // Array
}</code></pre>
                    <p class="text-muted small"><em>Note: Comments shown above are for explanation only—real JSON cannot have comments.</em></p>
                </section>

                <!-- JSON Objects -->
                <section id="json-objects" class="mb-5">
                    <h2 class="h3 fw-bold mb-4">6. JSON Objects</h2>
                    
                    <p>A JSON object is a collection of key-value pairs enclosed in curly braces <code>{ }</code>.</p>
                    
                    <pre class="bg-dark text-light p-4 rounded"><code>{
  "firstName": "Emma",
  "lastName": "Wilson",
  "email": "emma@example.com"
}</code></pre>
                    
                    <h4>Accessing Object Values</h4>
                    <p>In JavaScript, you can access values using dot notation or bracket notation:</p>
                    
                    <pre class="bg-dark text-light p-4 rounded"><code>// If person contains the JSON above:
person.firstName      // "Emma"
person["lastName"]    // "Wilson"</code></pre>
                </section>

                <!-- JSON Arrays -->
                <section id="json-arrays" class="mb-5">
                    <h2 class="h3 fw-bold mb-4">7. JSON Arrays</h2>
                    
                    <p>Arrays are ordered lists of values enclosed in square brackets <code>[ ]</code>.</p>
                    
                    <h4>Array of Strings</h4>
                    <pre class="bg-dark text-light p-4 rounded"><code>["apple", "banana", "cherry"]</code></pre>
                    
                    <h4>Array of Numbers</h4>
                    <pre class="bg-dark text-light p-4 rounded"><code>[10, 20, 30, 40, 50]</code></pre>
                    
                    <h4>Array of Objects</h4>
                    <p>This is very common—a list of similar items:</p>
                    <pre class="bg-dark text-light p-4 rounded"><code>[
  {"name": "Alice", "age": 25},
  {"name": "Bob", "age": 30},
  {"name": "Charlie", "age": 35}
]</code></pre>
                    
                    <h4>Accessing Array Values</h4>
                    <p>Arrays use zero-based indexing (first item is 0):</p>
                    <pre class="bg-dark text-light p-4 rounded"><code>// If fruits = ["apple", "banana", "cherry"]
fruits[0]    // "apple"
fruits[1]    // "banana"
fruits[2]    // "cherry"</code></pre>
                </section>

                <!-- Nested JSON -->
                <section id="nested-json" class="mb-5">
                    <h2 class="h3 fw-bold mb-4">8. Nested JSON</h2>
                    
                    <p>Real-world JSON often has objects inside objects, or arrays inside objects. This is called <strong>nesting</strong>.</p>
                    
                    <h4>Example: User Profile</h4>
                    <pre class="bg-dark text-light p-4 rounded"><code>{
  "user": {
    "id": 1001,
    "name": "Sarah Johnson",
    "contact": {
      "email": "sarah@example.com",
      "phone": "555-0123"
    },
    "orders": [
      {"orderId": "A100", "total": 59.99},
      {"orderId": "A101", "total": 124.50}
    ]
  }
}</code></pre>
                    
                    <h4>Accessing Nested Data</h4>
                    <pre class="bg-dark text-light p-4 rounded"><code>data.user.name                  // "Sarah Johnson"
data.user.contact.email         // "sarah@example.com"
data.user.orders[0].total       // 59.99
data.user.orders[1].orderId     // "A101"</code></pre>
                    
                    <p><a href="/json-path" class="btn btn-outline-primary btn-sm"><i class="bi bi-signpost me-1"></i> Learn more about JSON Path</a></p>
                </section>

                <!-- Using JSON in JavaScript -->
                <section id="using-json-javascript" class="mb-5">
                    <h2 class="h3 fw-bold mb-4">9. Using JSON in JavaScript</h2>
                    
                    <p>JavaScript provides two essential methods for working with JSON:</p>
                    
                    <h4><code>JSON.parse()</code> - Convert JSON String to Object</h4>
                    <p>When you receive JSON data (from a server, file, etc.), it comes as a string. Use <code>parse()</code> to convert it to a usable object:</p>
                    
                    <pre class="bg-dark text-light p-4 rounded"><code>// JSON string (received from server)
const jsonString = '{"name": "John", "age": 30}';

// Convert to JavaScript object
const user = JSON.parse(jsonString);

// Now you can use it
console.log(user.name);  // "John"
console.log(user.age);   // 30</code></pre>
                    
                    <h4><code>JSON.stringify()</code> - Convert Object to JSON String</h4>
                    <p>When you need to send data (to a server, save to file, etc.), convert your object to a JSON string:</p>
                    
                    <pre class="bg-dark text-light p-4 rounded"><code>// JavaScript object
const product = {
  name: "Laptop",
  price: 999,
  inStock: true
};

// Convert to JSON string
const jsonString = JSON.stringify(product);

console.log(jsonString);
// '{"name":"Laptop","price":999,"inStock":true}'</code></pre>
                    
                    <h4>Pretty Printing JSON</h4>
                    <p>Add spacing for readable output:</p>
                    <pre class="bg-dark text-light p-4 rounded"><code>JSON.stringify(product, null, 2);
// Output:
// {
//   "name": "Laptop",
//   "price": 999,
//   "inStock": true
// }</code></pre>
                    
                    <h4>Fetching JSON from a Server</h4>
                    <pre class="bg-dark text-light p-4 rounded"><code>// Modern approach using fetch
fetch('https://api.example.com/users')
  .then(response => response.json())
  .then(data => {
    console.log(data);  // JSON is already parsed!
  });

// Or with async/await
async function getUsers() {
  const response = await fetch('https://api.example.com/users');
  const users = await response.json();
  console.log(users);
}</code></pre>
                </section>

                <!-- Common Mistakes -->
                <section id="common-mistakes" class="mb-5">
                    <h2 class="h3 fw-bold mb-4">10. Common Mistakes to Avoid</h2>
                    
                    <div class="accordion" id="mistakesAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#mistake1">
                                    Mistake #1: Using Single Quotes
                                </button>
                            </h3>
                            <div id="mistake1" class="accordion-collapse collapse show" data-bs-parent="#mistakesAccordion">
                                <div class="accordion-body">
                                    <pre class="bg-danger bg-opacity-10 p-3 rounded"><code>{'name': 'John'}  // ❌ Wrong</code></pre>
                                    <pre class="bg-success bg-opacity-10 p-3 rounded"><code>{"name": "John"}  // ✅ Correct</code></pre>
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mistake2">
                                    Mistake #2: Trailing Commas
                                </button>
                            </h3>
                            <div id="mistake2" class="accordion-collapse collapse" data-bs-parent="#mistakesAccordion">
                                <div class="accordion-body">
                                    <pre class="bg-danger bg-opacity-10 p-3 rounded"><code>{
  "a": 1,
  "b": 2,  // ❌ Trailing comma after last item
}</code></pre>
                                    <pre class="bg-success bg-opacity-10 p-3 rounded"><code>{
  "a": 1,
  "b": 2   // ✅ No comma after last item
}</code></pre>
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mistake3">
                                    Mistake #3: Unquoted Keys
                                </button>
                            </h3>
                            <div id="mistake3" class="accordion-collapse collapse" data-bs-parent="#mistakesAccordion">
                                <div class="accordion-body">
                                    <pre class="bg-danger bg-opacity-10 p-3 rounded"><code>{name: "John"}    // ❌ Key without quotes</code></pre>
                                    <pre class="bg-success bg-opacity-10 p-3 rounded"><code>{"name": "John"}  // ✅ Key in double quotes</code></pre>
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mistake4">
                                    Mistake #4: Adding Comments
                                </button>
                            </h3>
                            <div id="mistake4" class="accordion-collapse collapse" data-bs-parent="#mistakesAccordion">
                                <div class="accordion-body">
                                    <pre class="bg-danger bg-opacity-10 p-3 rounded"><code>{
  "name": "John"  // This is a comment ❌
}</code></pre>
                                    <pre class="bg-success bg-opacity-10 p-3 rounded"><code>{
  "name": "John",
  "_comment": "Use a field if you need notes"  // ✅ Workaround
}</code></pre>
                                    <p class="mt-2 mb-0">Or use <a href="/jsonc-to-json">JSONC (JSON with Comments)</a> during development, then convert to JSON.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mistake5">
                                    Mistake #5: Using undefined
                                </button>
                            </h3>
                            <div id="mistake5" class="accordion-collapse collapse" data-bs-parent="#mistakesAccordion">
                                <div class="accordion-body">
                                    <pre class="bg-danger bg-opacity-10 p-3 rounded"><code>{"value": undefined}  // ❌ undefined doesn't exist in JSON</code></pre>
                                    <pre class="bg-success bg-opacity-10 p-3 rounded"><code>{"value": null}       // ✅ Use null instead</code></pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <p class="mt-4"><a href="/fix-json" class="btn btn-warning"><i class="bi bi-wrench me-1"></i> Fix JSON Errors Automatically</a></p>
                </section>

                <!-- Practice Exercises -->
                <section id="practice-exercises" class="mb-5">
                    <h2 class="h3 fw-bold mb-4">11. Practice Exercises</h2>
                    
                    <p>Try these exercises to test your understanding:</p>
                    
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <strong>Exercise 1: Create a Product</strong>
                        </div>
                        <div class="card-body">
                            <p>Create JSON for a product with: name, price, category, and inStock status.</p>
                            <details>
                                <summary class="btn btn-sm btn-outline-secondary">Show Solution</summary>
                                <pre class="bg-dark text-light p-3 rounded mt-3"><code>{
  "name": "Wireless Mouse",
  "price": 29.99,
  "category": "Electronics",
  "inStock": true
}</code></pre>
                            </details>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <strong>Exercise 2: Create a List</strong>
                        </div>
                        <div class="card-body">
                            <p>Create JSON for a shopping list with 3 items, each having name and quantity.</p>
                            <details>
                                <summary class="btn btn-sm btn-outline-secondary">Show Solution</summary>
                                <pre class="bg-dark text-light p-3 rounded mt-3"><code>{
  "shoppingList": [
    {"name": "Milk", "quantity": 2},
    {"name": "Bread", "quantity": 1},
    {"name": "Eggs", "quantity": 12}
  ]
}</code></pre>
                            </details>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <strong>Exercise 3: Find the Errors</strong>
                        </div>
                        <div class="card-body">
                            <p>This JSON has 3 errors. Can you find them?</p>
                            <pre class="bg-light p-3 rounded"><code>{
  'username': "admin",
  "email": 'admin@example.com',
  "active": True,
}</code></pre>
                            <details>
                                <summary class="btn btn-sm btn-outline-secondary">Show Solution</summary>
                                <div class="mt-3">
                                    <p><strong>Errors:</strong></p>
                                    <ol>
                                        <li><code>'username'</code> - Single quotes on key (should be double quotes)</li>
                                        <li><code>'admin@example.com'</code> - Single quotes on string value</li>
                                        <li><code>True</code> - Capital T (should be lowercase <code>true</code>)</li>
                                        <li>Trailing comma after the last property</li>
                                    </ol>
                                    <p><strong>Corrected JSON:</strong></p>
                                    <pre class="bg-dark text-light p-3 rounded"><code>{
  "username": "admin",
  "email": "admin@example.com",
  "active": true
}</code></pre>
                                </div>
                            </details>
                        </div>
                    </div>
                </section>

                <!-- Next Steps -->
                <section class="mb-5">
                    <h2 class="h3 fw-bold mb-4">What's Next?</h2>
                    
                    <p>Now that you understand JSON basics, explore these topics:</p>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="/blog/json-in-multiple-languages" class="card h-100 text-decoration-none">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="bi bi-code-square text-primary me-2"></i>JSON in Multiple Languages</h5>
                                    <p class="card-text text-muted">Learn to use JSON in Python, Java, PHP, and more.</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="/blog/json-schema-explained" class="card h-100 text-decoration-none">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="bi bi-shield-check text-primary me-2"></i>JSON Schema</h5>
                                    <p class="card-text text-muted">Validate JSON structure with JSON Schema.</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="/blog/json-api-best-practices" class="card h-100 text-decoration-none">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="bi bi-globe text-primary me-2"></i>JSON API Best Practices</h5>
                                    <p class="card-text text-muted">Design clean, consistent JSON APIs.</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="/blog/common-json-errors" class="card h-100 text-decoration-none">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="bi bi-bug text-primary me-2"></i>Common JSON Errors</h5>
                                    <p class="card-text text-muted">Troubleshoot JSON parsing problems.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </section>

                <!-- Tools CTA -->
                <section class="bg-light rounded p-4">
                    <h3 class="h5 mb-3">Practice with Our Free Tools</h3>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="/json-formatter" class="btn btn-primary"><i class="bi bi-braces me-1"></i> JSON Formatter</a>
                        <a href="/fix-json" class="btn btn-outline-primary"><i class="bi bi-wrench me-1"></i> Fix JSON</a>
                        <a href="/json-tree" class="btn btn-outline-primary"><i class="bi bi-diagram-3 me-1"></i> JSON Tree Viewer</a>
                        <a href="/json-path" class="btn btn-outline-primary"><i class="bi bi-signpost me-1"></i> JSON Path Tester</a>
                    </div>
                </section>
            </div>
        </article>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/layout.js"></script>
</body>
</html>
