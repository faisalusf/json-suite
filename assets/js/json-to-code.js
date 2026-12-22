/* JSON to Code Generator - Multiple Languages */
;(function() {
'use strict';

const SAMPLE_JSON = `{
  "id": 1,
  "username": "johndoe",
  "email": "john@example.com",
  "isActive": true,
  "age": 30,
  "balance": 1234.56,
  "tags": ["developer", "typescript"],
  "profile": {
    "firstName": "John",
    "lastName": "Doe",
    "avatar": "https://example.com/avatar.png"
  },
  "settings": {
    "theme": "dark",
    "notifications": true,
    "language": "en"
  },
  "createdAt": "2024-01-15T10:30:00Z"
}`;

const statusEl = () => document.getElementById('status');

// Utility functions
function capitalize(str) {
  return str.charAt(0).toUpperCase() + str.slice(1);
}

function toPascalCase(str) {
  return str.replace(/[-_](\w)/g, (_, c) => c.toUpperCase())
            .replace(/^(\w)/, (_, c) => c.toUpperCase());
}

function toCamelCase(str) {
  return str.replace(/[-_](\w)/g, (_, c) => c.toUpperCase())
            .replace(/^(\w)/, (_, c) => c.toLowerCase());
}

function toSnakeCase(str) {
  return str.replace(/([A-Z])/g, '_$1').toLowerCase().replace(/^_/, '');
}

function inferType(value) {
  if (value === null) return 'null';
  if (Array.isArray(value)) {
    if (value.length === 0) return 'array:any';
    return 'array:' + inferType(value[0]);
  }
  if (typeof value === 'object') return 'object';
  if (typeof value === 'boolean') return 'boolean';
  if (typeof value === 'number') {
    return Number.isInteger(value) ? 'integer' : 'float';
  }
  if (typeof value === 'string') {
    // Check for date patterns
    if (/^\d{4}-\d{2}-\d{2}(T\d{2}:\d{2}:\d{2})?/.test(value)) return 'datetime';
    return 'string';
  }
  return 'any';
}

// ============ PYTHON ============
function generatePython(data, className = 'Root') {
  const classes = [];
  
  function processObject(obj, name) {
    const fields = [];
    const nestedClasses = [];
    
    for (const [key, value] of Object.entries(obj)) {
      const snakeKey = toSnakeCase(key);
      const type = inferType(value);
      
      let pyType;
      if (type === 'string') pyType = 'str';
      else if (type === 'datetime') pyType = 'str';  // or datetime
      else if (type === 'integer') pyType = 'int';
      else if (type === 'float') pyType = 'float';
      else if (type === 'boolean') pyType = 'bool';
      else if (type === 'null') pyType = 'Optional[Any]';
      else if (type.startsWith('array:')) {
        const itemType = type.split(':')[1];
        if (itemType === 'object' && Array.isArray(value) && value.length > 0) {
          const nestedName = toPascalCase(key) + 'Item';
          nestedClasses.push(processObject(value[0], nestedName));
          pyType = `List[${nestedName}]`;
        } else {
          const mappedType = itemType === 'string' ? 'str' : itemType === 'integer' ? 'int' : 'Any';
          pyType = `List[${mappedType}]`;
        }
      } else if (type === 'object') {
        const nestedName = toPascalCase(key);
        nestedClasses.push(processObject(value, nestedName));
        pyType = nestedName;
      } else {
        pyType = 'Any';
      }
      
      fields.push({ key: snakeKey, originalKey: key, type: pyType });
    }
    
    return { name, fields, nestedClasses };
  }
  
  function renderClass(classInfo) {
    let code = `@dataclass\nclass ${classInfo.name}:\n`;
    if (classInfo.fields.length === 0) {
      code += '    pass\n';
    } else {
      for (const field of classInfo.fields) {
        code += `    ${field.key}: ${field.type}\n`;
      }
    }
    return code;
  }
  
  const rootClass = processObject(data, className);
  
  // Collect all classes in order (nested first)
  function collectClasses(classInfo) {
    let result = [];
    for (const nested of classInfo.nestedClasses) {
      result = result.concat(collectClasses(nested));
    }
    result.push(classInfo);
    return result;
  }
  
  const allClasses = collectClasses(rootClass);
  
  let output = `from dataclasses import dataclass\nfrom typing import List, Optional, Any\n\n`;
  output += allClasses.map(renderClass).join('\n');
  
  return output;
}

// ============ GO ============
function generateGo(data, structName = 'Root') {
  const structs = [];
  
  function processObject(obj, name) {
    const fields = [];
    const nestedStructs = [];
    
    for (const [key, value] of Object.entries(obj)) {
      const goKey = toPascalCase(key);
      const type = inferType(value);
      
      let goType;
      if (type === 'string' || type === 'datetime') goType = 'string';
      else if (type === 'integer') goType = 'int';
      else if (type === 'float') goType = 'float64';
      else if (type === 'boolean') goType = 'bool';
      else if (type === 'null') goType = 'interface{}';
      else if (type.startsWith('array:')) {
        const itemType = type.split(':')[1];
        if (itemType === 'object' && Array.isArray(value) && value.length > 0) {
          const nestedName = toPascalCase(key) + 'Item';
          nestedStructs.push(processObject(value[0], nestedName));
          goType = `[]${nestedName}`;
        } else {
          const mappedType = itemType === 'string' ? 'string' : itemType === 'integer' ? 'int' : 'interface{}';
          goType = `[]${mappedType}`;
        }
      } else if (type === 'object') {
        const nestedName = toPascalCase(key);
        nestedStructs.push(processObject(value, nestedName));
        goType = nestedName;
      } else {
        goType = 'interface{}';
      }
      
      fields.push({ key: goKey, jsonKey: key, type: goType });
    }
    
    return { name, fields, nestedStructs };
  }
  
  function renderStruct(structInfo) {
    let code = `type ${structInfo.name} struct {\n`;
    for (const field of structInfo.fields) {
      code += `\t${field.key} ${field.type} \`json:"${field.jsonKey}"\`\n`;
    }
    code += `}\n`;
    return code;
  }
  
  const rootStruct = processObject(data, structName);
  
  function collectStructs(structInfo) {
    let result = [];
    for (const nested of structInfo.nestedStructs) {
      result = result.concat(collectStructs(nested));
    }
    result.push(structInfo);
    return result;
  }
  
  const allStructs = collectStructs(rootStruct);
  
  let output = `package main\n\n`;
  output += allStructs.map(renderStruct).join('\n');
  
  return output;
}

// ============ JAVA ============
function generateJava(data, className = 'Root') {
  const classes = [];
  
  function processObject(obj, name) {
    const fields = [];
    const nestedClasses = [];
    
    for (const [key, value] of Object.entries(obj)) {
      const type = inferType(value);
      
      let javaType;
      if (type === 'string' || type === 'datetime') javaType = 'String';
      else if (type === 'integer') javaType = 'Integer';
      else if (type === 'float') javaType = 'Double';
      else if (type === 'boolean') javaType = 'Boolean';
      else if (type === 'null') javaType = 'Object';
      else if (type.startsWith('array:')) {
        const itemType = type.split(':')[1];
        if (itemType === 'object' && Array.isArray(value) && value.length > 0) {
          const nestedName = toPascalCase(key) + 'Item';
          nestedClasses.push(processObject(value[0], nestedName));
          javaType = `List<${nestedName}>`;
        } else {
          const mappedType = itemType === 'string' ? 'String' : itemType === 'integer' ? 'Integer' : 'Object';
          javaType = `List<${mappedType}>`;
        }
      } else if (type === 'object') {
        const nestedName = toPascalCase(key);
        nestedClasses.push(processObject(value, nestedName));
        javaType = nestedName;
      } else {
        javaType = 'Object';
      }
      
      fields.push({ key: toCamelCase(key), jsonKey: key, type: javaType });
    }
    
    return { name, fields, nestedClasses };
  }
  
  function renderClass(classInfo) {
    let code = `public class ${classInfo.name} {\n`;
    
    // Fields
    for (const field of classInfo.fields) {
      code += `    @JsonProperty("${field.jsonKey}")\n`;
      code += `    private ${field.type} ${field.key};\n\n`;
    }
    
    // Getters and setters
    for (const field of classInfo.fields) {
      const capKey = capitalize(field.key);
      code += `    public ${field.type} get${capKey}() {\n`;
      code += `        return ${field.key};\n`;
      code += `    }\n\n`;
      code += `    public void set${capKey}(${field.type} ${field.key}) {\n`;
      code += `        this.${field.key} = ${field.key};\n`;
      code += `    }\n\n`;
    }
    
    code += `}\n`;
    return code;
  }
  
  const rootClass = processObject(data, className);
  
  function collectClasses(classInfo) {
    let result = [];
    for (const nested of classInfo.nestedClasses) {
      result = result.concat(collectClasses(nested));
    }
    result.push(classInfo);
    return result;
  }
  
  const allClasses = collectClasses(rootClass);
  
  let output = `import com.fasterxml.jackson.annotation.JsonProperty;\nimport java.util.List;\n\n`;
  output += allClasses.map(renderClass).join('\n');
  
  return output;
}

// ============ C# ============
function generateCSharp(data, className = 'Root') {
  const classes = [];
  
  function processObject(obj, name) {
    const fields = [];
    const nestedClasses = [];
    
    for (const [key, value] of Object.entries(obj)) {
      const type = inferType(value);
      
      let csType;
      if (type === 'string') csType = 'string';
      else if (type === 'datetime') csType = 'DateTime';
      else if (type === 'integer') csType = 'int';
      else if (type === 'float') csType = 'double';
      else if (type === 'boolean') csType = 'bool';
      else if (type === 'null') csType = 'object';
      else if (type.startsWith('array:')) {
        const itemType = type.split(':')[1];
        if (itemType === 'object' && Array.isArray(value) && value.length > 0) {
          const nestedName = toPascalCase(key) + 'Item';
          nestedClasses.push(processObject(value[0], nestedName));
          csType = `List<${nestedName}>`;
        } else {
          const mappedType = itemType === 'string' ? 'string' : itemType === 'integer' ? 'int' : 'object';
          csType = `List<${mappedType}>`;
        }
      } else if (type === 'object') {
        const nestedName = toPascalCase(key);
        nestedClasses.push(processObject(value, nestedName));
        csType = nestedName;
      } else {
        csType = 'object';
      }
      
      fields.push({ key: toPascalCase(key), jsonKey: key, type: csType });
    }
    
    return { name, fields, nestedClasses };
  }
  
  function renderClass(classInfo) {
    let code = `public class ${classInfo.name}\n{\n`;
    for (const field of classInfo.fields) {
      code += `    [JsonProperty("${field.jsonKey}")]\n`;
      code += `    public ${field.type} ${field.key} { get; set; }\n\n`;
    }
    code += `}\n`;
    return code;
  }
  
  const rootClass = processObject(data, className);
  
  function collectClasses(classInfo) {
    let result = [];
    for (const nested of classInfo.nestedClasses) {
      result = result.concat(collectClasses(nested));
    }
    result.push(classInfo);
    return result;
  }
  
  const allClasses = collectClasses(rootClass);
  
  let output = `using System;\nusing System.Collections.Generic;\nusing Newtonsoft.Json;\n\n`;
  output += allClasses.map(renderClass).join('\n');
  
  return output;
}

// ============ KOTLIN ============
function generateKotlin(data, className = 'Root') {
  const classes = [];
  
  function processObject(obj, name) {
    const fields = [];
    const nestedClasses = [];
    
    for (const [key, value] of Object.entries(obj)) {
      const type = inferType(value);
      
      let ktType;
      if (type === 'string' || type === 'datetime') ktType = 'String';
      else if (type === 'integer') ktType = 'Int';
      else if (type === 'float') ktType = 'Double';
      else if (type === 'boolean') ktType = 'Boolean';
      else if (type === 'null') ktType = 'Any?';
      else if (type.startsWith('array:')) {
        const itemType = type.split(':')[1];
        if (itemType === 'object' && Array.isArray(value) && value.length > 0) {
          const nestedName = toPascalCase(key) + 'Item';
          nestedClasses.push(processObject(value[0], nestedName));
          ktType = `List<${nestedName}>`;
        } else {
          const mappedType = itemType === 'string' ? 'String' : itemType === 'integer' ? 'Int' : 'Any';
          ktType = `List<${mappedType}>`;
        }
      } else if (type === 'object') {
        const nestedName = toPascalCase(key);
        nestedClasses.push(processObject(value, nestedName));
        ktType = nestedName;
      } else {
        ktType = 'Any';
      }
      
      fields.push({ key: toCamelCase(key), jsonKey: key, type: ktType });
    }
    
    return { name, fields, nestedClasses };
  }
  
  function renderClass(classInfo) {
    const params = classInfo.fields.map(f => 
      `    @SerializedName("${f.jsonKey}")\n    val ${f.key}: ${f.type}`
    ).join(',\n\n');
    
    return `data class ${classInfo.name}(\n${params}\n)\n`;
  }
  
  const rootClass = processObject(data, className);
  
  function collectClasses(classInfo) {
    let result = [];
    for (const nested of classInfo.nestedClasses) {
      result = result.concat(collectClasses(nested));
    }
    result.push(classInfo);
    return result;
  }
  
  const allClasses = collectClasses(rootClass);
  
  let output = `import com.google.gson.annotations.SerializedName\n\n`;
  output += allClasses.map(renderClass).join('\n');
  
  return output;
}

// ============ SWIFT ============
function generateSwift(data, structName = 'Root') {
  const structs = [];
  
  function processObject(obj, name) {
    const fields = [];
    const nestedStructs = [];
    
    for (const [key, value] of Object.entries(obj)) {
      const type = inferType(value);
      
      let swiftType;
      if (type === 'string') swiftType = 'String';
      else if (type === 'datetime') swiftType = 'Date';
      else if (type === 'integer') swiftType = 'Int';
      else if (type === 'float') swiftType = 'Double';
      else if (type === 'boolean') swiftType = 'Bool';
      else if (type === 'null') swiftType = 'Any?';
      else if (type.startsWith('array:')) {
        const itemType = type.split(':')[1];
        if (itemType === 'object' && Array.isArray(value) && value.length > 0) {
          const nestedName = toPascalCase(key) + 'Item';
          nestedStructs.push(processObject(value[0], nestedName));
          swiftType = `[${nestedName}]`;
        } else {
          const mappedType = itemType === 'string' ? 'String' : itemType === 'integer' ? 'Int' : 'Any';
          swiftType = `[${mappedType}]`;
        }
      } else if (type === 'object') {
        const nestedName = toPascalCase(key);
        nestedStructs.push(processObject(value, nestedName));
        swiftType = nestedName;
      } else {
        swiftType = 'Any';
      }
      
      fields.push({ key: toCamelCase(key), jsonKey: key, type: swiftType });
    }
    
    return { name, fields, nestedStructs };
  }
  
  function renderStruct(structInfo) {
    let code = `struct ${structInfo.name}: Codable {\n`;
    
    for (const field of structInfo.fields) {
      code += `    let ${field.key}: ${field.type}\n`;
    }
    
    // CodingKeys if needed
    const needsCodingKeys = structInfo.fields.some(f => f.key !== f.jsonKey);
    if (needsCodingKeys) {
      code += `\n    enum CodingKeys: String, CodingKey {\n`;
      for (const field of structInfo.fields) {
        if (field.key !== field.jsonKey) {
          code += `        case ${field.key} = "${field.jsonKey}"\n`;
        } else {
          code += `        case ${field.key}\n`;
        }
      }
      code += `    }\n`;
    }
    
    code += `}\n`;
    return code;
  }
  
  const rootStruct = processObject(data, structName);
  
  function collectStructs(structInfo) {
    let result = [];
    for (const nested of structInfo.nestedStructs) {
      result = result.concat(collectStructs(nested));
    }
    result.push(structInfo);
    return result;
  }
  
  const allStructs = collectStructs(rootStruct);
  
  let output = `import Foundation\n\n`;
  output += allStructs.map(renderStruct).join('\n');
  
  return output;
}

// ============ RUST ============
function generateRust(data, structName = 'Root') {
  const structs = [];
  
  function processObject(obj, name) {
    const fields = [];
    const nestedStructs = [];
    
    for (const [key, value] of Object.entries(obj)) {
      const snakeKey = toSnakeCase(key);
      const type = inferType(value);
      
      let rustType;
      if (type === 'string' || type === 'datetime') rustType = 'String';
      else if (type === 'integer') rustType = 'i64';
      else if (type === 'float') rustType = 'f64';
      else if (type === 'boolean') rustType = 'bool';
      else if (type === 'null') rustType = 'Option<serde_json::Value>';
      else if (type.startsWith('array:')) {
        const itemType = type.split(':')[1];
        if (itemType === 'object' && Array.isArray(value) && value.length > 0) {
          const nestedName = toPascalCase(key) + 'Item';
          nestedStructs.push(processObject(value[0], nestedName));
          rustType = `Vec<${nestedName}>`;
        } else {
          const mappedType = itemType === 'string' ? 'String' : itemType === 'integer' ? 'i64' : 'serde_json::Value';
          rustType = `Vec<${mappedType}>`;
        }
      } else if (type === 'object') {
        const nestedName = toPascalCase(key);
        nestedStructs.push(processObject(value, nestedName));
        rustType = nestedName;
      } else {
        rustType = 'serde_json::Value';
      }
      
      fields.push({ key: snakeKey, jsonKey: key, type: rustType });
    }
    
    return { name, fields, nestedStructs };
  }
  
  function renderStruct(structInfo) {
    let code = `#[derive(Debug, Serialize, Deserialize)]\npub struct ${structInfo.name} {\n`;
    
    for (const field of structInfo.fields) {
      if (field.key !== field.jsonKey) {
        code += `    #[serde(rename = "${field.jsonKey}")]\n`;
      }
      code += `    pub ${field.key}: ${field.type},\n`;
    }
    
    code += `}\n`;
    return code;
  }
  
  const rootStruct = processObject(data, structName);
  
  function collectStructs(structInfo) {
    let result = [];
    for (const nested of structInfo.nestedStructs) {
      result = result.concat(collectStructs(nested));
    }
    result.push(structInfo);
    return result;
  }
  
  const allStructs = collectStructs(rootStruct);
  
  let output = `use serde::{Deserialize, Serialize};\n\n`;
  output += allStructs.map(renderStruct).join('\n');
  
  return output;
}

// ============ PHP ============
function generatePHP(data, className = 'Root') {
  const classes = [];
  
  function processObject(obj, name) {
    const fields = [];
    const nestedClasses = [];
    
    for (const [key, value] of Object.entries(obj)) {
      const type = inferType(value);
      
      let phpType;
      if (type === 'string' || type === 'datetime') phpType = 'string';
      else if (type === 'integer') phpType = 'int';
      else if (type === 'float') phpType = 'float';
      else if (type === 'boolean') phpType = 'bool';
      else if (type === 'null') phpType = 'mixed';
      else if (type.startsWith('array:')) {
        const itemType = type.split(':')[1];
        if (itemType === 'object' && Array.isArray(value) && value.length > 0) {
          const nestedName = toPascalCase(key) + 'Item';
          nestedClasses.push(processObject(value[0], nestedName));
          phpType = 'array'; // PHP 8.1+ could use array<NestedName>
        } else {
          phpType = 'array';
        }
      } else if (type === 'object') {
        const nestedName = toPascalCase(key);
        nestedClasses.push(processObject(value, nestedName));
        phpType = nestedName;
      } else {
        phpType = 'mixed';
      }
      
      fields.push({ key: toCamelCase(key), jsonKey: key, type: phpType });
    }
    
    return { name, fields, nestedClasses };
  }
  
  function renderClass(classInfo) {
    let code = `class ${classInfo.name}\n{\n`;
    
    // Properties
    for (const field of classInfo.fields) {
      code += `    public ${field.type} $${field.key};\n`;
    }
    
    // Constructor
    code += `\n    public function __construct(array $data = [])\n    {\n`;
    for (const field of classInfo.fields) {
      code += `        $this->${field.key} = $data['${field.jsonKey}'] ?? null;\n`;
    }
    code += `    }\n`;
    
    // toArray method
    code += `\n    public function toArray(): array\n    {\n`;
    code += `        return [\n`;
    for (const field of classInfo.fields) {
      code += `            '${field.jsonKey}' => $this->${field.key},\n`;
    }
    code += `        ];\n`;
    code += `    }\n`;
    
    code += `}\n`;
    return code;
  }
  
  const rootClass = processObject(data, className);
  
  function collectClasses(classInfo) {
    let result = [];
    for (const nested of classInfo.nestedClasses) {
      result = result.concat(collectClasses(nested));
    }
    result.push(classInfo);
    return result;
  }
  
  const allClasses = collectClasses(rootClass);
  
  let output = `<?php\n\ndeclare(strict_types=1);\n\n`;
  output += allClasses.map(renderClass).join('\n');
  
  return output;
}

// Main generators object
const generators = {
  python: generatePython,
  go: generateGo,
  java: generateJava,
  csharp: generateCSharp,
  kotlin: generateKotlin,
  swift: generateSwift,
  rust: generateRust,
  php: generatePHP
};

const languageNames = {
  python: 'Python',
  go: 'Go',
  java: 'Java',
  csharp: 'C#',
  kotlin: 'Kotlin',
  swift: 'Swift',
  rust: 'Rust',
  php: 'PHP'
};

window.doGenerate = function() {
  const input = document.getElementById('input').value.trim();
  const output = document.getElementById('output');
  const language = document.getElementById('languageSelect').value;
  const className = document.getElementById('className').value || 'Root';
  
  if (!input) {
    Utils.showStatus(statusEl(), '⚠ Please enter some JSON', 'warn');
    return;
  }
  
  const { data, error } = Utils.parseJSON(input);
  if (error) {
    Utils.showStatus(statusEl(), '✗ Invalid JSON: ' + error, 'err');
    return;
  }
  
  if (typeof data !== 'object' || data === null || Array.isArray(data)) {
    Utils.showStatus(statusEl(), '⚠ Please provide a JSON object (not array or primitive)', 'warn');
    return;
  }
  
  try {
    const generator = generators[language];
    const result = generator(data, className);
    output.value = result;
    Utils.showStatus(statusEl(), `✓ Generated ${languageNames[language]} code`, 'ok');
  } catch (e) {
    Utils.showStatus(statusEl(), '✗ Generation failed: ' + e.message, 'err');
  }
  
  updateMeta();
};

window.doCopy = function() {
  const output = document.getElementById('output').value;
  if (!output) {
    Utils.showStatus(statusEl(), '⚠ Nothing to copy', 'warn');
    return;
  }
  navigator.clipboard.writeText(output).then(() => {
    Utils.showStatus(statusEl(), '✓ Copied to clipboard', 'ok');
  });
};

window.doDownload = function() {
  const output = document.getElementById('output').value;
  const language = document.getElementById('languageSelect').value;
  if (!output) {
    Utils.showStatus(statusEl(), '⚠ Nothing to download', 'warn');
    return;
  }
  
  const extensions = {
    python: 'py', go: 'go', java: 'java', csharp: 'cs',
    kotlin: 'kt', swift: 'swift', rust: 'rs', php: 'php'
  };
  
  const filename = `generated.${extensions[language]}`;
  Utils.downloadFile(output, filename, 'text/plain');
  Utils.showStatus(statusEl(), `✓ Downloaded ${filename}`, 'ok');
};

window.doClear = function() {
  document.getElementById('input').value = '';
  document.getElementById('output').value = '';
  Utils.clearStatus(statusEl());
  updateMeta();
};

window.loadSample = function() {
  document.getElementById('input').value = SAMPLE_JSON;
  document.getElementById('output').value = '';
  Utils.showStatus(statusEl(), '✓ Sample loaded — select language and generate', 'ok');
  updateMeta();
};

function updateMeta() {
  const input = document.getElementById('input').value;
  const output = document.getElementById('output').value;
  document.getElementById('inputMeta').textContent = input ? Utils.formatBytes(input.length) : '';
  document.getElementById('outputMeta').textContent = output ? Utils.formatBytes(output.length) : '';
}

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('input').addEventListener('input', updateMeta);
  document.getElementById('languageSelect').addEventListener('change', () => {
    if (document.getElementById('input').value.trim()) {
      doGenerate();
    }
  });
  
  Utils.setupDropZone(document.getElementById('dropZone'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) {
      Utils.showStatus(statusEl(), '✗ ' + check.msg, 'err');
      return;
    }
    const text = await Utils.readFile(file);
    document.getElementById('input').value = text;
    Utils.showStatus(statusEl(), '✓ File loaded: ' + file.name, 'ok');
    updateMeta();
  });
});

})();
