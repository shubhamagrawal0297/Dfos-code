# Generation checklist

Before returning code:

1. Find the relevant ManEx implementation and verify its exact signature.
2. Confirm every referenced runtime variable exists in `01_RUNTIME_CONTEXT.md` or is created in the snippet.
3. Return only the snippet that belongs at the developer marker, plus `blocks` that isolate each top-level variable and function. Match `knowledge_base/examples/`.
4. Keep the first column unindented; nested blocks use normal four-space indentation. Never wrap `code` in markdown fences.
5. Do not include imports already supplied by the compiler.
6. Do not print secrets, entire request payloads, or personal data.
7. Do not add empty-result fallback dictionaries, REPLACE_WITH_ scanners, or raise ValueError around mail or submit_form.
8. Use the user's exact recipient email only when the user supplied it.
9. State missing identifiers as assumptions/warnings; never silently fabricate them.
10. Reference the exact source paths used to decide the implementation.
11. If/else is a baseline construct. Whenever the use case branches, emit one top-level `if`/`elif`/`else` block. Nested ManEx calls stay inside that block. Never return empty `code` or empty block `code`.
12. When more than one data source is needed, emit one query assignment and one `call_runitme_data` per source. Each is its own block.

Generated code is a draft. A human must review it in the editor before the existing DfOS submit/create-DAG action is enabled.

