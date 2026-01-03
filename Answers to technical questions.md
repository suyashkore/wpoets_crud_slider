# Answers to technical questions

## 1) How long did you spend on the coding test? What would you add if you had more time?

I would plan to spend around 6–10 hours for an initial solid version:
- Database schema + seed data
- Core PHP CRUD (tabs + slides) with image upload
- Frontend UI (desktop tabs + linked slider + square image, mobile accordion + image background slider)
- Basic validation and error handling
- Documentation (README + setup)

If I had more time, I would add:
- Better UI matching to the exact design system (spacing/typography/colors) using the provided styleguide
- A small authentication layer for `/admin` (session login)
- Image optimization (resize/compress, multiple sizes) + lazy-loading
- Unit/feature tests (at least for DB functions and upload validation)
- Accessibility improvements (ARIA states, keyboard navigation for tabs/slider)
- Better caching strategy for frontend data and DB query optimization

## 2) How would you track down a performance issue in production? Have you ever had to do this?

A practical approach:
1. Confirm the problem: what pages/endpoints are slow, and what “slow” means (TTFB, total load time).
2. Measure from the outside:
   - Browser performance tools / Lighthouse
   - Server response timings (TTFB), error rates, request rate spikes
3. Check server metrics:
   - CPU, RAM, disk I/O, network
   - PHP-FPM/Apache/Nginx process health
   - MySQL slow query log and DB CPU/locks
4. Add/inspect tracing and logs:
   - Request logs with timing (per route)
   - DB query timings (slow queries, N+1 queries)
   - Error logs for exceptions, timeouts, 500s
5. Reproduce and isolate:
   - Identify specific queries or code paths causing latency
   - Use profiling tools (Xdebug profiling, Blackfire) in a safe environment
6. Fix + verify:
   - Optimize queries (indexes, reduce data, pagination)
   - Cache expensive reads (server-side cache, HTTP cache headers)
   - Reduce payload size (minify assets, compress responses)
   - Validate improvements using the same metrics

Yes, I have tracked performance issues in production environments by checking server/DB metrics, enabling slow query logs, and fixing N+1 queries and missing indexes. I also validate with before/after measurements (response time percentiles and error rates).

## 3) Please describe yourself using JSON

```json
{
  "role": "Full-stack web developer",
  "primary_stack": {
    "frontend": ["HTML5", "CSS3", "JavaScript", "jQuery", "Bootstrap"],
    "backend": ["PHP (core and frameworks)", "REST APIs"],
    "database": ["MySQL"]
  },
  "strengths": [
    "Building CRUD systems with clean database design",
    "Design-to-code implementation with responsive layouts",
    "Debugging and performance optimization",
    "Writing maintainable code with good separation of concerns"
  ],
  "ways_of_working": [
    "Small iterative commits",
    "Prefer clarity over overengineering",
    "Add documentation for setup and usage",
    "Validate edge cases and user inputs"
  ]
}
```
