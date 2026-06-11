import duckdb
import os
import glob
import pandas as pd
import re

DB_PATH = 'f1.duckdb'
RAW_DIR = 'raw'

def load_data():
    connection = duckdb.connect(DB_PATH)
    print(f"Connected to DuckDB at {DB_PATH}")

    schedule_file = os.path.join(RAW_DIR, 'schedule.txt')
    df_schedule = pd.read_csv(schedule_file, sep=' ')
    connection.execute("DROP TABLE IF EXISTS raw_schedule")
    connection.execute("CREATE TABLE raw_schedule AS SELECT * FROM df_schedule")

    categories = ['laps', 'race_control_messages', 'session_results', 'weather']

    for cat in categories:
        table_name = f"raw_{cat}"
        connection.execute(f"DROP TABLE IF EXISTS {table_name}")
        first_file = True
        
        for root, dirs, files in os.walk(RAW_DIR):
            for file in files:
                if cat in file and file.endswith(('.csv', '.json')):
                    file_path = os.path.join(root, file)
                    meta_data = re.search(r"(\d{8})_([^_]+)_([^_]+)", file)
                    file_date = meta_data.group(1) if meta_data else "unknown"
                    file_location = meta_data.group(2) if meta_data else "unknown"
                    file_session = meta_data.group(3) if meta_data else "unknown"

                    read_function = "read_csv_auto" if file.endswith('.csv') else "read_json_auto"

                    # For laps and weather CSV files, exclude the unnamed column
                    # De functionaliteit om bij weather en laps de 1e kolom te exluderen heb ik met behulp van GithubCopilot (Microsoft, 2026), ik weet niet welk model. Met als prompt:
                    # Bij de raw data hebben alle laps.csv en weather.csv bij de eerste kolom een unnamed kolom. Deze moet genegeerd worden want hier staat onrelevante data in, gewoon de row van de csv. Deze moet dus niet in de database komen
                    # origineel was de query dit:
                    # query = f"""
                    #             SELECT *, 
                    #                    '{file_date}' as file_date, 
                    #                    '{file_location}' as file_location,
                    #                    '{file_session}' as file_session
                    #             FROM {read_function}('{file_path}')
                    #         """

                    if file.endswith('.csv') and cat in ['laps', 'weather']:
                        temp_result = connection.execute(f"SELECT * FROM {read_function}('{file_path}') LIMIT 0").description
                        all_cols = [col[0] for col in temp_result]
                        unnamed_cols = [col for col in all_cols if col.startswith('column') and col[6:].isdigit()]
                        if unnamed_cols:
                            exclude_clause = ', '.join(unnamed_cols)
                            query = f"""
                                SELECT * EXCLUDE ({exclude_clause}), 
                                       '{file_date}' as file_date, 
                                       '{file_location}' as file_location,
                                       '{file_session}' as file_session
                                FROM {read_function}('{file_path}')
                            """
                        else:
                            query = f"""
                                SELECT *, 
                                       '{file_date}' as file_date, 
                                       '{file_location}' as file_location,
                                       '{file_session}' as file_session
                                FROM {read_function}('{file_path}')
                            """
                    else:
                        query = f"""
                            SELECT *, 
                                   '{file_date}' as file_date, 
                                   '{file_location}' as file_location,
                                   '{file_session}' as file_session
                            FROM {read_function}('{file_path}')
                        """

                    if first_file:
                        connection.execute(f"CREATE TABLE {table_name} AS {query}")
                        first_file = False
                    else:
                        connection.execute(f"INSERT INTO {table_name} BY NAME {query}")

        print(f"Table {table_name} consolidated and loaded.") 
    connection.close()
    print("Data loading complete and connection closed.")

if __name__ == "__main__":
    load_data()
                
