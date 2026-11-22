#!/usr/bin/env python3
import pandas as pd
from pathlib import Path

def analyze_jmeter_csv(file_path):
    """Analyze JMeter CSV results"""
    df = pd.read_csv(file_path)

    # Basic metrics
    total_requests = len(df)
    success_count = len(df[df['success'] == True])
    error_count = len(df[df['success'] == False])
    success_rate = (success_count / total_requests * 100) if total_requests > 0 else 0

    # Response time metrics
    avg_response_time = df['elapsed'].mean()
    min_response_time = df['elapsed'].min()
    max_response_time = df['elapsed'].max()
    median_response_time = df['elapsed'].median()
    p90_response_time = df['elapsed'].quantile(0.9)
    p95_response_time = df['elapsed'].quantile(0.95)

    # By endpoint
    endpoint_stats = df.groupby('label').agg({
        'elapsed': ['count', 'mean', 'min', 'max', 'median'],
        'success': lambda x: (x == True).sum() / len(x) * 100
    }).round(2)

    print(f"\n{'='*60}")
    print(f"Load Test Analysis: {file_path}")
    print(f"{'='*60}")
    print(f"\nOverall Metrics:")
    print(f"  Total Requests: {total_requests}")
    print(f"  Successful: {success_count} ({success_rate:.2f}%)")
    print(f"  Errors: {error_count} ({100-success_rate:.2f}%)")
    print(f"\nResponse Time (ms):")
    print(f"  Average: {avg_response_time:.2f}")
    print(f"  Median: {median_response_time:.2f}")
    print(f"  Min: {min_response_time:.2f}")
    print(f"  Max: {max_response_time:.2f}")
    print(f"  90th Percentile: {p90_response_time:.2f}")
    print(f"  95th Percentile: {p95_response_time:.2f}")

    print(f"\nBy Endpoint:")
    print(endpoint_stats.to_string())

    return {
        'file': file_path,
        'total_requests': total_requests,
        'success_rate': success_rate,
        'avg_response_time': avg_response_time,
        'median_response_time': median_response_time,
        'p95_response_time': p95_response_time,
        'endpoint_stats': endpoint_stats
    }

if __name__ == '__main__':
    results_dir = Path(__file__).resolve().parents[1] / 'results' / 'public' / 'historical'
    files = [
        results_dir / 'jmeter-pilot-10vu-30s.csv',
        results_dir / 'jmeter-25vu-60s.csv',
        results_dir / 'jmeter-50vu-90s.csv'
    ]

    all_results = []
    for file in files:
        try:
            result = analyze_jmeter_csv(file)
            all_results.append(result)
        except Exception as e:
            print(f"Error analyzing {file}: {e}")

    # Summary comparison
    if all_results:
        print(f"\n{'='*60}")
        print("SUMMARY COMPARISON")
        print(f"{'='*60}")
        comparison = pd.DataFrame([{
            'Test': r['file'].name,
            'Total Requests': r['total_requests'],
            'Success Rate (%)': r['success_rate'],
            'Avg Response (ms)': r['avg_response_time'],
            'Median Response (ms)': r['median_response_time'],
            'P95 Response (ms)': r['p95_response_time']
        } for r in all_results])
        print(comparison.to_string(index=False))
