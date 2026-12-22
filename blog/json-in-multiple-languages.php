<?php
$pageTitle = "JSON in Multiple Languages - Python, JavaScript, Java, PHP, C#, Go, Ruby";
$pageDescription = "Learn how to parse, create, and manipulate JSON in different programming languages. Code examples for Python, JavaScript, Java, PHP, C#, Go, Ruby, and more.";
$canonicalURL = "https://jsonsuit.com/blog/json-in-multiple-languages";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <meta name="keywords" content="JSON Python, JSON JavaScript, JSON Java, JSON PHP, JSON C#, JSON Go, JSON Ruby, parse JSON, JSON examples">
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

    <!-- Prism.js for syntax highlighting -->
    <link href="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/themes/prism-tomorrow.min.css" rel="stylesheet">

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
                <li class="breadcrumb-item active">JSON in Multiple Languages</li>
            </ol>
        </nav>

        <article class="row justify-content-center">
            <div class="col-lg-10">
                <header class="mb-5">
                    <h1 class="display-5 fw-bold mb-3">JSON in Multiple Programming Languages</h1>
                    <p class="lead text-secondary">A comprehensive guide to working with JSON across different programming languages with practical code examples.</p>
                    <div class="text-muted small">
                        <i class="bi bi-clock me-1"></i> 15 min read
                        <span class="mx-2">|</span>
                        <i class="bi bi-calendar me-1"></i> Updated January 2024
                    </div>
                </header>

                <!-- Quick Navigation -->
                <div class="card mb-5">
                    <div class="card-header bg-light">
                        <h2 class="h6 mb-0"><i class="bi bi-code-square me-2"></i>Jump to Language</h2>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-2">
                            <a href="#javascript" class="btn btn-outline-warning btn-sm">JavaScript</a>
                            <a href="#python" class="btn btn-outline-primary btn-sm">Python</a>
                            <a href="#java" class="btn btn-outline-danger btn-sm">Java</a>
                            <a href="#php" class="btn btn-outline-info btn-sm">PHP</a>
                            <a href="#csharp" class="btn btn-outline-success btn-sm">C#</a>
                            <a href="#go" class="btn btn-outline-secondary btn-sm">Go</a>
                            <a href="#ruby" class="btn btn-outline-danger btn-sm">Ruby</a>
                            <a href="#rust" class="btn btn-outline-dark btn-sm">Rust</a>
                            <a href="#swift" class="btn btn-outline-warning btn-sm">Swift</a>
                            <a href="#kotlin" class="btn btn-outline-primary btn-sm">Kotlin</a>
                        </div>
                    </div>
                </div>

                <!-- Introduction -->
                <section class="mb-5">
                    <p>One of JSON's greatest strengths is its universal support across programming languages. While the syntax remains the same, each language has its own libraries and methods for working with JSON data. This guide provides practical examples for the most popular languages.</p>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-lightbulb me-2"></i>
                        <strong>Sample JSON Used:</strong> All examples use this JSON data:
                        <pre class="bg-dark text-light p-3 rounded mt-2 mb-0"><code>{
  "name": "John Doe",
  "age": 30,
  "email": "john@example.com",
  "hobbies": ["reading", "gaming", "hiking"],
  "address": {
    "city": "New York",
    "country": "USA"
  }
}</code></pre>
                    </div>
                </section>

                <!-- JavaScript -->
                <section id="javascript" class="mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-warning text-dark fs-6 me-3">JavaScript</span>
                        <h2 class="h3 fw-bold mb-0">JavaScript / Node.js</h2>
                    </div>
                    
                    <p>JavaScript has native JSON support with built-in <code>JSON</code> object. No external libraries needed.</p>
                    
                    <h4>Parse JSON String to Object</h4>
                    <pre class="language-javascript"><code>const jsonString = '{"name": "John Doe", "age": 30}';

// Parse JSON string to object
const user = JSON.parse(jsonString);

console.log(user.name);  // "John Doe"
console.log(user.age);   // 30</code></pre>

                    <h4>Convert Object to JSON String</h4>
                    <pre class="language-javascript"><code>const user = {
  name: "John Doe",
  age: 30,
  hobbies: ["reading", "gaming"]
};

// Convert to JSON string
const jsonString = JSON.stringify(user);
console.log(jsonString);
// '{"name":"John Doe","age":30,"hobbies":["reading","gaming"]}'

// Pretty print with 2-space indentation
const prettyJson = JSON.stringify(user, null, 2);
console.log(prettyJson);</code></pre>

                    <h4>Fetch JSON from API</h4>
                    <pre class="language-javascript"><code>// Using fetch (browser & Node 18+)
const response = await fetch('https://api.example.com/users/1');
const user = await response.json();
console.log(user.name);

// Using axios
const axios = require('axios');
const { data } = await axios.get('https://api.example.com/users/1');
console.log(data.name);</code></pre>

                    <h4>Read/Write JSON File (Node.js)</h4>
                    <pre class="language-javascript"><code>const fs = require('fs');

// Read JSON file
const data = JSON.parse(fs.readFileSync('data.json', 'utf8'));

// Write JSON file
fs.writeFileSync('output.json', JSON.stringify(data, null, 2));</code></pre>
                </section>

                <!-- Python -->
                <section id="python" class="mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary fs-6 me-3">Python</span>
                        <h2 class="h3 fw-bold mb-0">Python</h2>
                    </div>
                    
                    <p>Python includes the <code>json</code> module in its standard library.</p>
                    
                    <h4>Parse JSON String to Dictionary</h4>
                    <pre class="language-python"><code>import json

json_string = '{"name": "John Doe", "age": 30}'

# Parse JSON string to dictionary
user = json.loads(json_string)

print(user["name"])  # John Doe
print(user["age"])   # 30</code></pre>

                    <h4>Convert Dictionary to JSON String</h4>
                    <pre class="language-python"><code>import json

user = {
    "name": "John Doe",
    "age": 30,
    "hobbies": ["reading", "gaming"]
}

# Convert to JSON string
json_string = json.dumps(user)
print(json_string)

# Pretty print with indentation
pretty_json = json.dumps(user, indent=2)
print(pretty_json)

# Sort keys alphabetically
sorted_json = json.dumps(user, indent=2, sort_keys=True)
print(sorted_json)</code></pre>

                    <h4>Read/Write JSON File</h4>
                    <pre class="language-python"><code>import json

# Read JSON file
with open('data.json', 'r') as file:
    data = json.load(file)

# Write JSON file
with open('output.json', 'w') as file:
    json.dump(data, file, indent=2)</code></pre>

                    <h4>Fetch JSON from API</h4>
                    <pre class="language-python"><code>import requests

response = requests.get('https://api.example.com/users/1')
user = response.json()
print(user["name"])</code></pre>
                </section>

                <!-- Java -->
                <section id="java" class="mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-danger fs-6 me-3">Java</span>
                        <h2 class="h3 fw-bold mb-0">Java</h2>
                    </div>
                    
                    <p>Java requires external libraries. Popular choices are <strong>Jackson</strong>, <strong>Gson</strong>, and <strong>org.json</strong>.</p>
                    
                    <h4>Using Jackson (Recommended)</h4>
                    <pre class="language-java"><code>import com.fasterxml.jackson.databind.ObjectMapper;
import com.fasterxml.jackson.databind.JsonNode;

public class JsonExample {
    public static void main(String[] args) throws Exception {
        ObjectMapper mapper = new ObjectMapper();
        
        // Parse JSON string
        String json = "{\"name\": \"John Doe\", \"age\": 30}";
        JsonNode node = mapper.readTree(json);
        
        System.out.println(node.get("name").asText());  // John Doe
        System.out.println(node.get("age").asInt());    // 30
        
        // Convert to POJO
        User user = mapper.readValue(json, User.class);
        System.out.println(user.getName());
    }
}

// POJO class
class User {
    private String name;
    private int age;
    // getters and setters
}</code></pre>

                    <h4>Using Gson</h4>
                    <pre class="language-java"><code>import com.google.gson.Gson;
import com.google.gson.JsonObject;

public class GsonExample {
    public static void main(String[] args) {
        Gson gson = new Gson();
        
        // Parse JSON string
        String json = "{\"name\": \"John Doe\", \"age\": 30}";
        JsonObject obj = gson.fromJson(json, JsonObject.class);
        
        System.out.println(obj.get("name").getAsString());
        
        // Convert to POJO
        User user = gson.fromJson(json, User.class);
        
        // Convert POJO to JSON
        String jsonOutput = gson.toJson(user);
    }
}</code></pre>

                    <h4>Read/Write JSON File</h4>
                    <pre class="language-java"><code>import com.fasterxml.jackson.databind.ObjectMapper;
import java.io.File;

ObjectMapper mapper = new ObjectMapper();

// Read from file
User user = mapper.readValue(new File("data.json"), User.class);

// Write to file (pretty print)
mapper.writerWithDefaultPrettyPrinter()
      .writeValue(new File("output.json"), user);</code></pre>
                </section>

                <!-- PHP -->
                <section id="php" class="mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-info fs-6 me-3">PHP</span>
                        <h2 class="h3 fw-bold mb-0">PHP</h2>
                    </div>
                    
                    <p>PHP has built-in JSON functions: <code>json_encode()</code> and <code>json_decode()</code>.</p>
                    
                    <h4>Parse JSON String to Array/Object</h4>
                    <pre class="language-php"><code>&lt;?php
$jsonString = '{"name": "John Doe", "age": 30}';

// Parse to object (default)
$user = json_decode($jsonString);
echo $user->name;  // John Doe
echo $user->age;   // 30

// Parse to associative array
$userArray = json_decode($jsonString, true);
echo $userArray["name"];  // John Doe
echo $userArray["age"];   // 30</code></pre>

                    <h4>Convert Array to JSON String</h4>
                    <pre class="language-php"><code>&lt;?php
$user = [
    "name" => "John Doe",
    "age" => 30,
    "hobbies" => ["reading", "gaming"]
];

// Convert to JSON string
$jsonString = json_encode($user);
echo $jsonString;

// Pretty print
$prettyJson = json_encode($user, JSON_PRETTY_PRINT);
echo $prettyJson;

// Handle Unicode properly
$jsonUnicode = json_encode($user, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);</code></pre>

                    <h4>Read/Write JSON File</h4>
                    <pre class="language-php"><code>&lt;?php
// Read JSON file
$json = file_get_contents('data.json');
$data = json_decode($json, true);

// Write JSON file
file_put_contents('output.json', json_encode($data, JSON_PRETTY_PRINT));</code></pre>

                    <h4>Error Handling</h4>
                    <pre class="language-php"><code>&lt;?php
$json = '{"invalid json}';
$data = json_decode($json);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo "JSON Error: " . json_last_error_msg();
}

// PHP 7.3+ with exceptions
try {
    $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $e) {
    echo "JSON Error: " . $e->getMessage();
}</code></pre>
                </section>

                <!-- C# -->
                <section id="csharp" class="mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-success fs-6 me-3">C#</span>
                        <h2 class="h3 fw-bold mb-0">C# / .NET</h2>
                    </div>
                    
                    <p>.NET has built-in <code>System.Text.Json</code> (recommended for .NET Core 3+) and <code>Newtonsoft.Json</code> (popular third-party).</p>
                    
                    <h4>Using System.Text.Json (Built-in)</h4>
                    <pre class="language-csharp"><code>using System.Text.Json;

// Define a class
public class User
{
    public string Name { get; set; }
    public int Age { get; set; }
    public List&lt;string&gt; Hobbies { get; set; }
}

// Parse JSON string to object
string json = "{\"Name\": \"John Doe\", \"Age\": 30}";
User user = JsonSerializer.Deserialize&lt;User&gt;(json);
Console.WriteLine(user.Name);

// Convert object to JSON string
string jsonOutput = JsonSerializer.Serialize(user);

// Pretty print
var options = new JsonSerializerOptions { WriteIndented = true };
string prettyJson = JsonSerializer.Serialize(user, options);</code></pre>

                    <h4>Using Newtonsoft.Json</h4>
                    <pre class="language-csharp"><code>using Newtonsoft.Json;

// Parse JSON string
string json = "{\"Name\": \"John Doe\", \"Age\": 30}";
User user = JsonConvert.DeserializeObject&lt;User&gt;(json);

// Convert to JSON string
string jsonOutput = JsonConvert.SerializeObject(user);

// Pretty print
string prettyJson = JsonConvert.SerializeObject(user, Formatting.Indented);

// Dynamic parsing (no class needed)
dynamic obj = JsonConvert.DeserializeObject(json);
Console.WriteLine(obj.Name);</code></pre>

                    <h4>Read/Write JSON File</h4>
                    <pre class="language-csharp"><code>using System.Text.Json;
using System.IO;

// Read JSON file
string json = File.ReadAllText("data.json");
User user = JsonSerializer.Deserialize&lt;User&gt;(json);

// Write JSON file
var options = new JsonSerializerOptions { WriteIndented = true };
string output = JsonSerializer.Serialize(user, options);
File.WriteAllText("output.json", output);</code></pre>
                </section>

                <!-- Go -->
                <section id="go" class="mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-secondary fs-6 me-3">Go</span>
                        <h2 class="h3 fw-bold mb-0">Go (Golang)</h2>
                    </div>
                    
                    <p>Go has built-in JSON support in the <code>encoding/json</code> package.</p>
                    
                    <h4>Parse JSON to Struct</h4>
                    <pre class="language-go"><code>package main

import (
    "encoding/json"
    "fmt"
)

type User struct {
    Name    string   `json:"name"`
    Age     int      `json:"age"`
    Hobbies []string `json:"hobbies"`
}

func main() {
    jsonStr := `{"name": "John Doe", "age": 30, "hobbies": ["reading"]}`
    
    var user User
    err := json.Unmarshal([]byte(jsonStr), &user)
    if err != nil {
        panic(err)
    }
    
    fmt.Println(user.Name)  // John Doe
    fmt.Println(user.Age)   // 30
}</code></pre>

                    <h4>Convert Struct to JSON</h4>
                    <pre class="language-go"><code>user := User{
    Name:    "John Doe",
    Age:     30,
    Hobbies: []string{"reading", "gaming"},
}

// Convert to JSON
jsonBytes, err := json.Marshal(user)
fmt.Println(string(jsonBytes))

// Pretty print
prettyBytes, err := json.MarshalIndent(user, "", "  ")
fmt.Println(string(prettyBytes))</code></pre>

                    <h4>Read/Write JSON File</h4>
                    <pre class="language-go"><code>import (
    "encoding/json"
    "os"
)

// Read JSON file
file, _ := os.ReadFile("data.json")
var user User
json.Unmarshal(file, &user)

// Write JSON file
output, _ := json.MarshalIndent(user, "", "  ")
os.WriteFile("output.json", output, 0644)</code></pre>
                </section>

                <!-- Ruby -->
                <section id="ruby" class="mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-danger fs-6 me-3">Ruby</span>
                        <h2 class="h3 fw-bold mb-0">Ruby</h2>
                    </div>
                    
                    <p>Ruby includes the <code>json</code> library in its standard library.</p>
                    
                    <h4>Parse JSON String to Hash</h4>
                    <pre class="language-ruby"><code>require 'json'

json_string = '{"name": "John Doe", "age": 30}'

# Parse JSON string to hash
user = JSON.parse(json_string)

puts user["name"]  # John Doe
puts user["age"]   # 30

# Parse with symbol keys
user = JSON.parse(json_string, symbolize_names: true)
puts user[:name]   # John Doe</code></pre>

                    <h4>Convert Hash to JSON String</h4>
                    <pre class="language-ruby"><code>require 'json'

user = {
  name: "John Doe",
  age: 30,
  hobbies: ["reading", "gaming"]
}

# Convert to JSON string
json_string = user.to_json
puts json_string

# Or using JSON.generate
json_string = JSON.generate(user)

# Pretty print
pretty_json = JSON.pretty_generate(user)
puts pretty_json</code></pre>

                    <h4>Read/Write JSON File</h4>
                    <pre class="language-ruby"><code>require 'json'

# Read JSON file
data = JSON.parse(File.read('data.json'))

# Write JSON file
File.write('output.json', JSON.pretty_generate(data))</code></pre>
                </section>

                <!-- Rust -->
                <section id="rust" class="mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-dark fs-6 me-3">Rust</span>
                        <h2 class="h3 fw-bold mb-0">Rust</h2>
                    </div>
                    
                    <p>Rust uses the <code>serde</code> and <code>serde_json</code> crates for JSON handling.</p>
                    
                    <h4>Add to Cargo.toml</h4>
                    <pre class="language-toml"><code>[dependencies]
serde = { version = "1.0", features = ["derive"] }
serde_json = "1.0"</code></pre>

                    <h4>Parse JSON to Struct</h4>
                    <pre class="language-rust"><code>use serde::{Deserialize, Serialize};
use serde_json;

#[derive(Serialize, Deserialize, Debug)]
struct User {
    name: String,
    age: u32,
    hobbies: Vec&lt;String&gt;,
}

fn main() {
    let json_str = r#"{"name": "John Doe", "age": 30, "hobbies": ["reading"]}"#;
    
    // Parse JSON string to struct
    let user: User = serde_json::from_str(json_str).unwrap();
    
    println!("{}", user.name);  // John Doe
    println!("{}", user.age);   // 30
}</code></pre>

                    <h4>Convert Struct to JSON</h4>
                    <pre class="language-rust"><code>let user = User {
    name: String::from("John Doe"),
    age: 30,
    hobbies: vec![String::from("reading")],
};

// Convert to JSON string
let json_string = serde_json::to_string(&user).unwrap();
println!("{}", json_string);

// Pretty print
let pretty_json = serde_json::to_string_pretty(&user).unwrap();
println!("{}", pretty_json);</code></pre>
                </section>

                <!-- Swift -->
                <section id="swift" class="mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-warning text-dark fs-6 me-3">Swift</span>
                        <h2 class="h3 fw-bold mb-0">Swift</h2>
                    </div>
                    
                    <p>Swift has built-in JSON support with <code>Codable</code> protocol and <code>JSONDecoder</code>/<code>JSONEncoder</code>.</p>
                    
                    <h4>Parse JSON to Struct</h4>
                    <pre class="language-swift"><code>import Foundation

struct User: Codable {
    let name: String
    let age: Int
    let hobbies: [String]
}

let jsonString = """
{"name": "John Doe", "age": 30, "hobbies": ["reading"]}
"""

// Parse JSON string to struct
let jsonData = jsonString.data(using: .utf8)!
let user = try JSONDecoder().decode(User.self, from: jsonData)

print(user.name)  // John Doe
print(user.age)   // 30</code></pre>

                    <h4>Convert Struct to JSON</h4>
                    <pre class="language-swift"><code>let user = User(name: "John Doe", age: 30, hobbies: ["reading"])

let encoder = JSONEncoder()
encoder.outputFormatting = .prettyPrinted

let jsonData = try encoder.encode(user)
let jsonString = String(data: jsonData, encoding: .utf8)!
print(jsonString)</code></pre>
                </section>

                <!-- Kotlin -->
                <section id="kotlin" class="mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary fs-6 me-3">Kotlin</span>
                        <h2 class="h3 fw-bold mb-0">Kotlin</h2>
                    </div>
                    
                    <p>Kotlin commonly uses <code>kotlinx.serialization</code> or Java libraries like Jackson/Gson.</p>
                    
                    <h4>Using kotlinx.serialization</h4>
                    <pre class="language-kotlin"><code>import kotlinx.serialization.*
import kotlinx.serialization.json.*

@Serializable
data class User(
    val name: String,
    val age: Int,
    val hobbies: List&lt;String&gt;
)

fun main() {
    val jsonString = """{"name": "John Doe", "age": 30, "hobbies": ["reading"]}"""
    
    // Parse JSON string to data class
    val user = Json.decodeFromString&lt;User&gt;(jsonString)
    println(user.name)  // John Doe
    
    // Convert data class to JSON string
    val json = Json.encodeToString(user)
    println(json)
    
    // Pretty print
    val prettyJson = Json { prettyPrint = true }.encodeToString(user)
    println(prettyJson)
}</code></pre>
                </section>

                <!-- Comparison Table -->
                <section class="mb-5">
                    <h2 class="h3 fw-bold mb-4">Quick Reference Comparison</h2>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Language</th>
                                    <th>Parse Function</th>
                                    <th>Stringify Function</th>
                                    <th>Built-in?</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>JavaScript</strong></td>
                                    <td><code>JSON.parse()</code></td>
                                    <td><code>JSON.stringify()</code></td>
                                    <td>✅ Yes</td>
                                </tr>
                                <tr>
                                    <td><strong>Python</strong></td>
                                    <td><code>json.loads()</code></td>
                                    <td><code>json.dumps()</code></td>
                                    <td>✅ Yes</td>
                                </tr>
                                <tr>
                                    <td><strong>Java</strong></td>
                                    <td><code>mapper.readValue()</code></td>
                                    <td><code>mapper.writeValueAsString()</code></td>
                                    <td>❌ Jackson/Gson</td>
                                </tr>
                                <tr>
                                    <td><strong>PHP</strong></td>
                                    <td><code>json_decode()</code></td>
                                    <td><code>json_encode()</code></td>
                                    <td>✅ Yes</td>
                                </tr>
                                <tr>
                                    <td><strong>C#</strong></td>
                                    <td><code>JsonSerializer.Deserialize()</code></td>
                                    <td><code>JsonSerializer.Serialize()</code></td>
                                    <td>✅ Yes (.NET Core 3+)</td>
                                </tr>
                                <tr>
                                    <td><strong>Go</strong></td>
                                    <td><code>json.Unmarshal()</code></td>
                                    <td><code>json.Marshal()</code></td>
                                    <td>✅ Yes</td>
                                </tr>
                                <tr>
                                    <td><strong>Ruby</strong></td>
                                    <td><code>JSON.parse()</code></td>
                                    <td><code>.to_json</code></td>
                                    <td>✅ Yes</td>
                                </tr>
                                <tr>
                                    <td><strong>Rust</strong></td>
                                    <td><code>serde_json::from_str()</code></td>
                                    <td><code>serde_json::to_string()</code></td>
                                    <td>❌ serde_json</td>
                                </tr>
                                <tr>
                                    <td><strong>Swift</strong></td>
                                    <td><code>JSONDecoder().decode()</code></td>
                                    <td><code>JSONEncoder().encode()</code></td>
                                    <td>✅ Yes</td>
                                </tr>
                                <tr>
                                    <td><strong>Kotlin</strong></td>
                                    <td><code>Json.decodeFromString()</code></td>
                                    <td><code>Json.encodeToString()</code></td>
                                    <td>❌ kotlinx.serialization</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Tools CTA -->
                <section class="bg-light rounded p-4">
                    <h3 class="h5 mb-3">Generate Code from JSON</h3>
                    <p>Use our <strong>JSON to Code Generator</strong> to automatically create type definitions and parsing code for your JSON:</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="/json-to-code" class="btn btn-primary"><i class="bi bi-code-slash me-1"></i> JSON to Code Generator</a>
                        <a href="/json-to-typescript" class="btn btn-outline-primary"><i class="bi bi-filetype-tsx me-1"></i> JSON to TypeScript</a>
                        <a href="/json-formatter" class="btn btn-outline-primary"><i class="bi bi-braces me-1"></i> JSON Formatter</a>
                    </div>
                </section>
            </div>
        </article>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/prism.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-javascript.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-python.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-java.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-php.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-csharp.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-go.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-ruby.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-rust.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-swift.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-kotlin.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-toml.min.js"></script>
    <script src="/assets/js/layout.js"></script>
</body>
</html>
